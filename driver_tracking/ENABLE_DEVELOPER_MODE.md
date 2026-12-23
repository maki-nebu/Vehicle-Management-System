# Enable Windows Developer Mode

## Quick Fix:

### Option 1: Open Settings Automatically
Run this command in PowerShell:
```powershell
start ms-settings:developers
```

Then:
1. Toggle "Developer Mode" to ON
2. Wait for it to install
3. Come back and run: `flutter run`

### Option 2: Manual Steps
1. Press `Windows + I` (Opens Settings)
2. Go to: **Privacy & Security** → **For developers**
3. Turn ON: **Developer Mode**
4. Wait for installation to complete
5. Restart PowerShell/Terminal
6. Run: `flutter run`

---

## Why This is Needed:

Flutter needs Developer Mode to create symlinks for plugin files on Windows.

---

## After Enabling:

Run these commands:
```bash
flutter clean
flutter pub get
flutter run
```

Your new VMS logo icon will be installed! 🎉
