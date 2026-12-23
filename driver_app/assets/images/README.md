# Assets Directory

This directory contains all the image assets used in the VMS Driver app.

## Image Assets
- Place app icons in this directory
- Add vehicle images, logos, and other graphics
- Recommended formats: PNG, JPG, SVG

## Usage
Reference images in pubspec.yaml under assets:
```yaml
flutter:
  assets:
    - assets/images/
```

## File Naming Convention
- Use lowercase with underscores
- Be descriptive: `vehicle_icon.png`, `driver_avatar.png`
- Include size in filename if needed: `logo_512x512.png`