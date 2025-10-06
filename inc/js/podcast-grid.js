function setEqualHeightForSection(sectionSelector, secondSelector, groupSizeBreakpoints) {
    var elementsToResize = $(sectionSelector).find(secondSelector);
    elementsToResize.css('height', 'auto'); // Reset height to auto first

    var windowWidth = $(window).width();
    var groupSize = 1; // default

    // Use provided breakpoints or fallback to defaults
    var breakpoints = groupSizeBreakpoints || [
        { min: 1200, size: 5 },
        { min: 992, size: 4 },
        { min: 768, size: 3 },
        { min: 480, size: 2 },
        { min: 0, size: 1 }
    ];

    for (var b = 0; b < breakpoints.length; b++) {
        if (windowWidth >= breakpoints[b].min) {
            groupSize = breakpoints[b].size;
            break;
        }
    }

    for (var i = 0; i < elementsToResize.length; i += groupSize) {
        var tallestHeight = 0;
        var group = elementsToResize.slice(i, i + groupSize);

        group.each(function () {
            var height = $(this).outerHeight();
            if (height > tallestHeight) {
                tallestHeight = height;
            }
        });

        group.height(tallestHeight);
    }
}
jQuery(function ($) {
    // Wait for DOM to be fully loaded (implicit in jQuery(function($){...}))
    const grid = $('#podcast-grid');
    const tabs = $('#podcast-tabs [role="tab"]');
    const prev = $('#pg-prev');
    const next = $('#pg-next');
    const numbersContainer = $('#pg-numbers');

    const PAGE_SIZE = 9;
    let currentAlbum = null;
    let currentPage = 1;
    let total = 0;

    function msToMin(ms) { return Math.round(ms / 60000); }

    function generatePagination(currentPage, totalPages) {
        numbersContainer.empty();
        
        if (totalPages <= 1) return;

        const maxVisible = 5; // Maximum number of page buttons to show
        let startPage = Math.max(1, currentPage - Math.floor(maxVisible / 2));
        let endPage = Math.min(totalPages, startPage + maxVisible - 1);

        // Adjust start if we're near the end
        if (endPage - startPage + 1 < maxVisible) {
            startPage = Math.max(1, endPage - maxVisible + 1);
        }

        // Add first page and ellipsis if needed
        if (startPage > 1) {
            numbersContainer.append(`
                <button class="pg-number w-[40px] h-[40px] flex items-center justify-center text-[16px] font-medium hover:text-[#FF4314] transition-colors ${currentPage === 1 ? 'text-[#FF4314] font-bold' : 'text-[#333]'}" data-page="1">1</button>
            `);
            
            if (startPage > 2) {
                numbersContainer.append(`<span class="text-[#333] px-2">...</span>`);
            }
        }

        // Add visible page numbers
        for (let i = startPage; i <= endPage; i++) {
            const isActive = i === currentPage;
            numbersContainer.append(`
                <button class="pg-number w-[40px] h-[40px] flex items-center justify-center text-[16px] font-medium hover:text-[#FF4314] transition-colors ${isActive ? 'text-[#FF4314] font-bold' : 'text-[#333]'}" data-page="${i}">${i}</button>
            `);
        }

        // Add ellipsis and last page if needed
        if (endPage < totalPages) {
            if (endPage < totalPages - 1) {
                numbersContainer.append(`<span class="text-[#333] px-2">...</span>`);
            }
            
            numbersContainer.append(`
                <button class="pg-number w-[40px] h-[40px] flex items-center justify-center text-[16px] font-medium hover:text-[#FF4314] transition-colors ${currentPage === totalPages ? 'text-[#FF4314] font-bold' : 'text-[#333]'}" data-page="${totalPages}">${totalPages}</button>
            `);
        }

        // Add click handlers for page numbers
        numbersContainer.find('.pg-number').on('click', function() {
            const page = parseInt($(this).data('page'));
            if (page !== currentPage && currentAlbum) {
                load(currentAlbum, page);
            }
        });
    }

    function card(track) {
        const img = track.image || `${window.location.origin}/wp-content/assets/img/global/header_logo.png`;
        const minutes = track.duration_ms ? `${msToMin(track.duration_ms)} min` : '';
        const link = track.external_url || '#';
        const artistName = track.description.replace('Artist: ', '') || 'Unknown Artist';
        return `
            <div class="blog_content shadow-[0_4px_15px_0_rgba(0,0,0,0.05)]" onclick="window.location.href='${link}'">
            <div class="image relative">
                <img loading="lazy" 
                     src="${img}" 
                     alt="${track.name}" 
                     title="${track.name}" 
                     onerror="this.onerror=null;this.src='${window.location.origin}/wp-content/themes/spark-yes/assets/img/global/header_logo.png';" 
                     class="min-h-[350px] w-full object-cover" 
                     data-src="${img}" 
                     decoding="async" 
                     width="509.344" 
                     height="350">
                <div class="flex items-center absolute bottom-[30px] right-[30px] bg-white px-[10px] py-[5px] rounded-[2px] gap-x-[10px]">
                <div class="image">
                    <img loading="lazy" 
                         src="https://secure.gravatar.com/avatar/8c9689fb60bd7c4c56112540c064fea2dea8e61c4e527dd53f7adfea094b490b?s=96&d=mm&r=g" 
                         alt="${artistName}" 
                         title="${artistName}" 
                         onerror="this.onerror=null;this.src='${window.location.origin}/wp-content/themes/spark-yes/assets/img/global/header_logo.png';" 
                         class="w-[30px] h-[30px] rounded-full m-0" 
                         width="30" 
                         height="30" 
                         data-src="https://secure.gravatar.com/avatar/8c9689fb60bd7c4c56112540c064fea2dea8e61c4e527dd53f7adfea094b490b?s=96&d=mm&r=g" 
                         decoding="async">
                </div>
                <p class="text-[14px]">${artistName}</p>
                </div>
            </div>
            <div class="main_content p-[30px] ">
                <p class="mb-[10px] text-[14px]">${track.release_date} · ${minutes}</p>
                <h3 class="">${track.name}</h3>
                <p>${track.description}</p>
                <a href="${link}" target="_blank" rel="noopener noreferrer" class="red_btn mt-[30px]">Listen Track</a>
            </div>
            </div>`;
    }

    function setLoading() {
        const skeletons = Array.from({ length: PAGE_SIZE })
            .map(() => `<div class="h-64 animate-pulse bg-gray-100 rounded-xl border"></div>`).join('');
        grid.html(skeletons);
    }

    async function load(albumId, page = 1) {
        currentAlbum = albumId;
        currentPage = page;
        setLoading();
        try {
            const data = await $.ajax({
                url: PodcastGrid.ajaxUrl,
                data: {
                    action: 'get_spotify_tracks',
                    album_id: albumId,
                    limit: PAGE_SIZE,
                    page: page
                }
            });

            if (!data.success) throw new Error(data.data?.message || 'Request failed');

            const { items, total: t } = data.data;
            total = t;
            grid.html(items.map(card).join(''));

            const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
            generatePagination(currentPage, totalPages);
            prev.prop('disabled', currentPage <= 1);
            next.prop('disabled', currentPage >= totalPages);
            setEqualHeightForSection('section.podcast_content', 'h3', [
                { min: 992, size: 3 },
                { min: 768, size: 2 },
                { min: 0, size: 1 }
            ]);

        } catch (err) {
            const errorMessage = err.responseJSON?.data?.message || err.statusText || err.message || 'An unknown error occurred';
            grid.html(`<div class="text-center text-red-600 py-8">Error: ${errorMessage}</div>`);
            numbersContainer.empty();
            prev.add(next).prop('disabled', true);
        }
    }

    // tab behavior
    tabs.on('click', function () {
        const $this = $(this);
        tabs.attr('aria-selected', 'false');
        $this.attr('aria-selected', 'true');
        load($this.data('album-id'), 1);
    });

    // pagination
    prev.on('click', () => currentAlbum && currentPage > 1 && load(currentAlbum, currentPage - 1));
    next.on('click', () => {
        const totalPages = Math.max(1, Math.ceil(total / PAGE_SIZE));
        if (currentAlbum && currentPage < totalPages) load(currentAlbum, currentPage + 1);
    });

    // initial load
    let firstActive = $('#podcast-tabs [role="tab"][aria-selected="true"]');
    if (!firstActive.length) {
        firstActive = $('#podcast-tabs [role="tab"]').first();
        firstActive.attr('aria-selected', 'true');
    }

    if (firstActive.length) {
        load(firstActive.data('album-id'), 1);
    }

});
