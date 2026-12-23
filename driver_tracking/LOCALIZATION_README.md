# Amharic Language Support - Implementation Guide

## ✅ What's Been Done

I've added Amharic (አማርኛ) language support to your app using JSON-based localization!

### Files Created:

1. **Language JSON Files:**
   - `assets/languages/en.json` - English translations
   - `assets/languages/am.json` - Amharic (አማርኛ) translations

2. **Localization Service:**
   - `lib/services/localization_service.dart` - Handles language switching and translations

3. **Language Selector Widget:**
   - `lib/widgets/language_selector.dart` - UI component to change language

### Setup Complete:
- ✅ JSON files with English & Amharic translations
- ✅ LocalizationService for managing translations
- ✅ Language selector widget with flags (🇺🇸 English, 🇪🇹 Amharic)
- ✅ Language preference saved in SharedPreferences
- ✅ Main.dart updated with localization delegates
- ✅ pubspec.yaml updated with language assets

## 🔧 How to Add Language Selector to Your Screens

### Option 1: Add to AppBar Actions (Recommended)

In any screen (like DashboardScreen, ProfileScreen, ComplaintListScreen):

```dart
import '../widgets/language_selector.dart';

// In your AppBar actions:
actions: [
  IconButton(
    icon: const Icon(Icons.language),
    onPressed: () {
      showModalBottomSheet(
        context: context,
        shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
        ),
        builder: (context) => Padding(
          padding: const EdgeInsets.all(16),
          child: LanguageSelector(
            onLanguageChanged: (locale) async {
              await LocalizationService().load(locale.languageCode);
              // Restart app or rebuild
              Navigator.of(context).pushAndRemoveUntil(
                MaterialPageRoute(builder: (_) => DashboardScreen(driver: widget.driver)),
                (route) => false,
              );
            },
          ),
        ),
      );
    },
  ),
],
```

### Option 2: Use Translations in Your Code

```dart
import '../services/localization_service.dart';

// Use the extension method:
Text('new_complaint'.tr(context)),

// Or use the service directly:
Text(LocalizationService().translate('submit_complaint')),
```

## 📝 Available Translation Keys

Check `assets/languages/en.json` for all available keys. Some examples:

```dart
'new_complaint' → "New Complaint" (EN) / "አዲስ ቅሬታ" (AM)
'submit_complaint' → "Submit Complaint" (EN) / "ቅሬታ አቅርብ" (AM)
'complaint_details' → "Complaint Details" (EN) / "የቅሬታ ዝርዝር" (AM)
'priority_low' → "Low" (EN) / "ዝቅተኛ" (AM)
'priority_medium' → "Medium" (EN) / "መካከለኛ" (AM)
'priority_high' → "High" (EN) / "ከፍተኛ" (AM)
```

## 🎯 Next Steps to Activate

1. **Add Language Button to Dashboard:**
   Update `dashboard_screen.dart` to pass the language change callback

2. **Replace Hardcoded Text:**
   Replace text like `"New Complaint"` with `"new_complaint".tr(context)`

3. **Test Language Switching:**
   - Open the language selector
   - Switch to Amharic (አማርኛ)
   - App will restart with Amharic translations

## 🔄 To Add More Languages

1. Create new JSON file: `assets/languages/[code].json`
2. Add locale to main.dart supportedLocales
3. Add option to language_selector.dart

## 📱 Testing

Currently the system is ready but NOT activated in the UI. You need to:
1. Add a language button somewhere (AppBar, Settings, Profile)
2. Call the LanguageSelector widget when button is tapped
3. App will reload with the selected language

Would you like me to:
- Add the language button to the Dashboard screen?
- Add it to the Profile screen?
- Replace all hardcoded text with translations in complaint screens?
