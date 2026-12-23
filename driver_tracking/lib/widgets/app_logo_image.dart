import 'package:flutter/material.dart';
import 'app_logo.dart';

/// App logo that uses image if available, falls back to widget logo
class AppLogoImage extends StatelessWidget {
  final double size;
  final bool circular;

  const AppLogoImage({
    super.key,
    this.size = 80,
    this.circular = true,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: circular
          ? BoxDecoration(
              shape: BoxShape.circle,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.3),
                  blurRadius: 20,
                  offset: const Offset(0, 8),
                ),
              ],
            )
          : BoxDecoration(
              borderRadius: BorderRadius.circular(size * 0.2),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.3),
                  blurRadius: 20,
                  offset: const Offset(0, 8),
                ),
              ],
            ),
      child: ClipRRect(
        borderRadius: circular
            ? BorderRadius.circular(size)
            : BorderRadius.circular(size * 0.2),
        child: Image.asset(
          'assets/logo.png',
          width: size,
          height: size,
          fit: BoxFit.contain,
          errorBuilder: (context, error, stackTrace) {
            // Fallback to widget logo if image not found
            return AppLogoCircular(size: size);
          },
        ),
      ),
    );
  }
}

/// Square variant
class AppLogoImageSquare extends StatelessWidget {
  final double size;

  const AppLogoImageSquare({
    super.key,
    this.size = 80,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      width: size,
      height: size,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(size * 0.15),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.3),
            blurRadius: 20,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(size * 0.15),
        child: Image.asset(
          'assets/logo.png',
          width: size,
          height: size,
          fit: BoxFit.contain,
          errorBuilder: (context, error, stackTrace) {
            // Fallback to widget logo if image not found
            return AppLogo(size: size, showBackground: true);
          },
        ),
      ),
    );
  }
}
