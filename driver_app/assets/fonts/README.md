# Fonts Directory

This directory contains custom fonts used in the VMS Driver app.

## Font Files
Add the Outfit font family files here:
- Outfit-Regular.ttf
- Outfit-Medium.ttf (weight: 500)
- Outfit-SemiBold.ttf (weight: 600)
- Outfit-Bold.ttf (weight: 700)

## Download Fonts
You can download the Outfit font family from:
- Google Fonts: https://fonts.google.com/specimen/Outfit
- Direct link: https://fonts.google.com/download?family=Outfit

## Font Configuration
Fonts are configured in pubspec.yaml:
```yaml
fonts:
  - family: Outfit
    fonts:
      - asset: assets/fonts/Outfit-Regular.ttf
      - asset: assets/fonts/Outfit-Medium.ttf
        weight: 500
      - asset: assets/fonts/Outfit-SemiBold.ttf
        weight: 600
      - asset: assets/fonts/Outfit-Bold.ttf
        weight: 700
```