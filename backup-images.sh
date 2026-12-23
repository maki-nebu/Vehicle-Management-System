#!/bin/bash
# Image Backup Script for Vehicle Management System
# Run this before transferring the project to backup all uploaded images

echo "========================================"
echo "VMS Image Backup Tool"
echo "========================================"
echo ""

# Create backup directory
BACKUP_DIR="vms-images-backup-$(date +%Y%m%d-%H%M%S)"
mkdir -p "$BACKUP_DIR"

echo "📁 Creating backup folder: $BACKUP_DIR"
echo ""

# Backup public/uploads
if [ -d "public/uploads" ]; then
    echo "✅ Backing up public/uploads..."
    cp -r public/uploads "$BACKUP_DIR/"
    echo "   ✓ public/uploads backed up"
else
    echo "⚠️  public/uploads not found"
fi

# Backup storage/app/public
if [ -d "storage/app/public" ]; then
    echo "✅ Backing up storage/app/public..."
    cp -r storage/app/public "$BACKUP_DIR/storage-public"
    echo "   ✓ storage/app/public backed up"
else
    echo "⚠️  storage/app/public not found"
fi

# Create zip archive
echo ""
echo "📦 Creating zip archive..."
zip -r "${BACKUP_DIR}.zip" "$BACKUP_DIR" > /dev/null 2>&1

if [ $? -eq 0 ]; then
    echo "   ✓ Archive created: ${BACKUP_DIR}.zip"
    
    # Get file size
    SIZE=$(du -h "${BACKUP_DIR}.zip" | cut -f1)
    echo "   📊 Size: $SIZE"
    
    # Remove temporary folder
    rm -rf "$BACKUP_DIR"
    
    echo ""
    echo "========================================"
    echo "✅ BACKUP COMPLETE!"
    echo "========================================"
    echo ""
    echo "📤 Transfer this file to the new server:"
    echo "   ${BACKUP_DIR}.zip"
    echo ""
    echo "📥 On the new server, run:"
    echo "   unzip ${BACKUP_DIR}.zip"
    echo "   cp -r ${BACKUP_DIR}/uploads public/"
    echo "   cp -r ${BACKUP_DIR}/storage-public/* storage/app/public/"
    echo ""
else
    echo "❌ Error creating zip archive"
    echo "   Folder still available at: $BACKUP_DIR"
fi
