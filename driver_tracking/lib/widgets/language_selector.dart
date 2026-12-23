import 'package:flutter/material.dart';
import '../services/localization_service.dart';
import '../main.dart' show Phoenix;

class LanguageSelector extends StatelessWidget {
  final VoidCallback? onLanguageChanged;

  const LanguageSelector({super.key, this.onLanguageChanged});

  @override
  Widget build(BuildContext context) {
    final currentLang = LocalizationService().currentLanguage;
    
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.1),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        mainAxisSize: MainAxisSize.min,
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(Icons.language, color: const Color(0xFF3B82F6), size: 24),
              const SizedBox(width: 12),
              Text(
                'language'.tr(context),
                style: const TextStyle(
                  fontSize: 18,
                  fontWeight: FontWeight.w900,
                  color: Color(0xFF111827),
                ),
              ),
            ],
          ),
          const SizedBox(height: 16),
          
          // English Option
          _buildLanguageOption(
            context: context,
            languageCode: 'en',
            languageName: 'English',
            flag: '🇺🇸',
            isSelected: currentLang == 'en',
            onTap: () async {
              await LocalizationService().load('en');
              Navigator.pop(context);
              // Restart the entire app
              if (context.mounted) {
                Phoenix.rebirth(context);
              }
            },
          ),
          
          const SizedBox(height: 12),
          
          // Amharic Option
          _buildLanguageOption(
            context: context,
            languageCode: 'am',
            languageName: 'አማርኛ (Amharic)',
            flag: '🇪🇹',
            isSelected: currentLang == 'am',
            onTap: () async {
              await LocalizationService().load('am');
              Navigator.pop(context);
              // Restart the entire app
              if (context.mounted) {
                Phoenix.rebirth(context);
              }
            },
          ),
        ],
      ),
    );
  }

  Widget _buildLanguageOption({
    required BuildContext context,
    required String languageCode,
    required String languageName,
    required String flag,
    required bool isSelected,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.transparent,
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(12),
        child: Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: isSelected 
                ? const Color(0xFF3B82F6).withOpacity(0.1)
                : Colors.grey[50],
            borderRadius: BorderRadius.circular(12),
            border: Border.all(
              color: isSelected 
                  ? const Color(0xFF3B82F6)
                  : Colors.grey[300]!,
              width: isSelected ? 2 : 1,
            ),
          ),
          child: Row(
            children: [
              Text(
                flag,
                style: const TextStyle(fontSize: 32),
              ),
              const SizedBox(width: 16),
              Expanded(
                child: Text(
                  languageName,
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: isSelected ? FontWeight.w900 : FontWeight.w600,
                    color: isSelected 
                        ? const Color(0xFF3B82F6)
                        : const Color(0xFF111827),
                  ),
                ),
              ),
              if (isSelected)
                const Icon(
                  Icons.check_circle,
                  color: Color(0xFF3B82F6),
                  size: 24,
                ),
            ],
          ),
        ),
      ),
    );
  }
}
