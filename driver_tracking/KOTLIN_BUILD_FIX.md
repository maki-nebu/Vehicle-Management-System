# Kotlin Build Fix - Cross-Drive Cache Corruption Issue

## Problem
The Kotlin incremental compilation cache was corrupted due to having files from different drive roots:
- Project location: `D:\projects\driver_tracking`
- Pub cache location: `C:\Users\user\AppData\Local\Pub\Cache`

This caused errors like:
```
java.lang.IllegalArgumentException: this and base files have different roots
```

## Solutions Applied

### 1. Cleaned All Caches
```bash
flutter clean
cd android && ./gradlew clean
# Deleted build directories manually
```

### 2. Updated android/gradle.properties
Simplified gradle.properties to remove deprecated settings:
```properties
org.gradle.jvmargs=-Xmx8G -XX:MaxMetaspaceSize=4G -XX:ReservedCodeCacheSize=512m -XX:+HeapDumpOnOutOfMemoryError
android.useAndroidX=true
org.gradle.daemon=true
org.gradle.parallel=true
org.gradle.caching=false
```

Removed:
- `android.newDsl=false` (deprecated)
- `android.builtInKotlin=false` (deprecated)
- `kotlin.incremental=false` (too slow)

### 3. Next Steps to Try

#### Option A: Build with Gradle directly (faster feedback)
```bash
cd android
./gradlew assembleDebug
```

#### Option B: Build APK
```bash
flutter build apk --debug
```

#### Option C: If still failing, disable incremental compilation temporarily
Add to android/gradle.properties:
```properties
kotlin.incremental=false
```
Note: This will make builds VERY slow but should work.

## Prevention
This issue typically happens when:
- Moving projects between drives
- Using tools that cache based on absolute paths
- Having system dependencies on different drives than the project

## If Problem Persists
1. Delete the entire `.gradle` folder in your user directory: `C:\Users\user\.gradle`
2. Delete Android Gradle cache: `android\.gradle`
3. Run: `./gradlew --stop` to kill all Gradle daemons
4. Clean and rebuild completely
