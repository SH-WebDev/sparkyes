# 🚀 Quick Deployment Guide

## Setup Complete! ✅

Your VS Code is now configured for automated deployment to your cPanel server.

## 📁 Files Created:
- `.vscode/sftp.json` - SFTP configuration
- `.vscode/tasks.json` - Build and deploy tasks

## 🚀 How to Deploy:

### Method 1: Full Project Sync (First time or major changes)
1. **Ctrl+Shift+P** → Type: `SFTP: Sync Local -> Remote`
2. Select your project folder
3. Wait for upload to complete

### Method 2: Upload Changed Files Only (Faster)
1. **Ctrl+Shift+P** → Type: `SFTP: Upload Project`
2. It will only upload modified files

### Method 3: Upload Single File
1. Right-click any file → `Upload`
2. Or save file → **Ctrl+Shift+P** → `SFTP: Upload Active File`

### Method 4: Using Tasks (Build + Deploy reminder)
1. **Ctrl+Shift+P** → `Tasks: Run Task`
2. Select "Deploy to Server"
3. Follow the instructions

## ⚡ Quick Workflow:

```bash
# 1. Make your changes
# 2. Build CSS (if needed)
npm run build

# 3. Deploy (choose one):
# - Ctrl+Shift+P > SFTP: Sync Local -> Remote (full sync)
# - Ctrl+Shift+P > SFTP: Upload Project (changed files only)
```

## 🔧 Configuration Details:

- **Server:** sparkyes.innovnational.com:1988
- **User:** sparkyesinnovnat  
- **Remote Path:** /home/sparkyesinnovnat/public_html/wp-content/themes/spark-yes
- **SSH Key:** C:\\Users\\SEO-WEBDEV\\.ssh\\id_rsa

## 📋 Ignored Files (won't upload):
- .vscode, .git, node_modules
- .DS_Store, *.log, *.zip
- README.md, .gitignore, .cpanel.yml

## 🚨 Troubleshooting:

**Connection Issues:**
- Check SSH key permissions
- Verify server is accessible on port 1988
- Test SSH connection manually first

**Upload Failures:**
- Check file permissions on server
- Ensure remote directory exists
- Try uploading single file first

**Authentication:**
- Verify SSH key path in .vscode/sftp.json
- Test SSH connection: `ssh sparkyesinnovnat@sparkyes.innovnational.com -p 1988`

## 💡 Pro Tips:

1. **Auto-upload on save:** Change `"uploadOnSave": true` in sftp.json
2. **Watch mode:** Keep `npm run watch` running for CSS changes
3. **Selective upload:** Right-click folders to upload specific directories
4. **Download from server:** Use `SFTP: Download Project` to sync from server

## 🎯 Recommended Workflow:

1. Work locally with `npm run watch` 
2. Test changes locally
3. Use `SFTP: Upload Project` for quick deploys
4. Use `SFTP: Sync Local -> Remote` for major updates

Happy deploying! 🚀