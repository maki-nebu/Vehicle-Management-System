# How to Use Language Selector

## 🌐 Switching Languages in the App

### Step 1: Find the Language Button
- Open the Driver Tracking app
- Look at the **top-right corner** of the Dashboard screen
- You'll see three buttons:
  - 🌐 **Language** (light blue button)
  - 🔔 **Notifications** (dark button)
  - 👤 **Profile** (circular avatar)

### Step 2: Open Language Selector
- **Tap** the language button (🌐)
- A bottom sheet will slide up with language options

### Step 3: Choose Your Language
You'll see two options:

#### English Option:
```
🇺🇸  English
```
- Tap to switch to English

#### Amharic Option:
```
🇪🇹  አማርኛ (Amharic)
```
- Tap to switch to Amharic

### Step 4: App Restarts
- The app will automatically restart
- All translated text will appear in your chosen language
- Your choice is **saved permanently** (persists even after closing the app)

## 📱 What Gets Translated?

Currently translated screens and elements:

### Complaint System:
- ✅ "My Complaints" → "ቅሬታዎቼ"
- ✅ "New Complaint" button → "አዲስ ቅሬታ"
- ✅ Status labels (Pending, Resolved, etc.)
- ✅ Priority levels (Low, Medium, High)
- ✅ Categories (Vehicle Issue, Safety Concern, etc.)

### Common Elements:
- ✅ Navigation menu items
- ✅ Action buttons (Save, Delete, Edit, etc.)
- ✅ Search and filter labels

## 🔄 Switching Back

To switch back to English (or any language):
1. Tap the language button (🌐) again
2. Select "English" (or your preferred language)
3. App restarts with the new language

## 💡 Tips

### Language Preference is Saved:
- Once you select a language, the app remembers it
- Next time you open the app, it starts in your chosen language
- No need to change it every time

### Both Languages Work:
- All features work in both English and Amharic
- Forms, buttons, and navigation are fully functional in both languages
- Backend API calls work regardless of language

### Visual Indicators:
- **Selected language** has:
  - ✅ Checkmark icon
  - Blue border
  - Light blue background
- **Unselected language** has:
  - Gray background
  - Gray border
  - No checkmark

## 🎯 For Developers

### Adding Translations to New Screens:

1. **Import the service**:
```dart
import '../services/localization_service.dart';
```

2. **Use the `.tr()` extension**:
```dart
// Before:
Text('My Complaints')

// After:
Text('complaints'.tr(context))
```

3. **Make sure keys exist in JSON files**:
- Check `assets/languages/en.json`
- Check `assets/languages/am.json`

### Translation Keys Available:

See `en.json` and `am.json` for all available keys:
- `app_name` - App title
- `complaints` - "My Complaints"
- `new_complaint` - "New Complaint"
- `status_pending` - "Pending"
- `priority_high` - "High"
- `category_general` - "General"
- And 50+ more...

## 📋 Example Translations

| English | Amharic (አማርኛ) |
|---------|----------------|
| My Complaints | ቅሬታዎቼ |
| New Complaint | አዲስ ቅሬታ |
| Submit Complaint | ቅሬታ አቅርብ |
| Pending | በመጠባበቅ ላይ |
| Resolved | ተፈትቷል |
| High Priority | ከፍተኛ |
| Vehicle Issue | የተሽከርካሪ ችግር |
| Safety Concern | የደህንነት ስጋት |

## 🚀 Next Steps

### Want More Screens Translated?
More screens can be translated! Just:
1. Identify hardcoded English text
2. Add translation key to JSON files
3. Use `.tr(context)` in the code
4. Rebuild the app

### Want More Languages?
To add more languages (e.g., Oromo, Tigrinya):
1. Create new JSON file: `assets/languages/or.json`
2. Add translations for all keys
3. Update `language_selector.dart` to add new option
4. Update `main.dart` supported locales

## ✅ Current Status

**Working Features**:
- ✅ Language selector button in Dashboard
- ✅ English and Amharic languages
- ✅ Complaint screens translated
- ✅ Language preference saved
- ✅ Smooth language switching

**APK Info**:
- Location: `build/app/outputs/flutter-apk/app-release.apk`
- Size: 68.1 MB
- Ready for installation and testing

---

**Questions?** Check the translation JSON files or ask the development team!
