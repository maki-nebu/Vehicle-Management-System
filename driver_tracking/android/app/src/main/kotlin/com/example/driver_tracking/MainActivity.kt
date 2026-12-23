package com.example.driver_tracking

import android.Manifest
import android.app.Activity
import android.content.Intent
import android.content.pm.PackageManager
import android.net.Uri
import android.provider.MediaStore
import androidx.core.app.ActivityCompat
import androidx.core.content.ContextCompat
import androidx.core.content.FileProvider
import io.flutter.embedding.android.FlutterActivity
import io.flutter.embedding.engine.FlutterEngine
import io.flutter.plugin.common.MethodChannel
import java.io.File
import java.io.IOException
import java.text.SimpleDateFormat
import java.util.*

class MainActivity : FlutterActivity() {
    private val CHANNEL = "com.example.driver_tracking/image_picker"
    private val PICK_IMAGE_REQUEST = 1
    private val TAKE_PHOTO_REQUEST = 2
    private val CAMERA_PERMISSION_REQUEST = 100
    private val STORAGE_PERMISSION_REQUEST = 101
    private var methodResult: MethodChannel.Result? = null
    private var currentPhotoPath: String? = null
    private var methodChannel: MethodChannel? = null
    private var pendingCameraAction = false

    override fun configureFlutterEngine(flutterEngine: FlutterEngine) {
        super.configureFlutterEngine(flutterEngine)
        
        methodChannel = MethodChannel(flutterEngine.dartExecutor.binaryMessenger, CHANNEL)
        methodChannel?.setMethodCallHandler { call, result ->
            methodResult = result
            
            when (call.method) {
                "pickImage" -> {
                    val source = call.argument<String>("source")
                    when (source) {
                        "gallery" -> {
                            if (checkStoragePermission()) {
                                pickImageFromGallery()
                            } else {
                                requestStoragePermission()
                            }
                        }
                        "camera" -> {
                            if (checkCameraPermission()) {
                                takePhoto()
                            } else {
                                pendingCameraAction = true
                                requestCameraPermission()
                            }
                        }
                        else -> result.error("INVALID_SOURCE", "Invalid image source", null)
                    }
                }
                else -> result.notImplemented()
            }
        }
    }

    override fun cleanUpFlutterEngine(flutterEngine: FlutterEngine) {
        super.cleanUpFlutterEngine(flutterEngine)
        methodChannel?.setMethodCallHandler(null)
        methodChannel = null
    }

    private fun checkCameraPermission(): Boolean {
        return ContextCompat.checkSelfPermission(
            this,
            Manifest.permission.CAMERA
        ) == PackageManager.PERMISSION_GRANTED
    }

    private fun checkStoragePermission(): Boolean {
        return ContextCompat.checkSelfPermission(
            this,
            Manifest.permission.READ_EXTERNAL_STORAGE
        ) == PackageManager.PERMISSION_GRANTED
    }

    private fun requestCameraPermission() {
        ActivityCompat.requestPermissions(
            this,
            arrayOf(Manifest.permission.CAMERA),
            CAMERA_PERMISSION_REQUEST
        )
    }

    private fun requestStoragePermission() {
        ActivityCompat.requestPermissions(
            this,
            arrayOf(Manifest.permission.READ_EXTERNAL_STORAGE),
            STORAGE_PERMISSION_REQUEST
        )
    }

    override fun onRequestPermissionsResult(
        requestCode: Int,
        permissions: Array<out String>,
        grantResults: IntArray
    ) {
        super.onRequestPermissionsResult(requestCode, permissions, grantResults)
        
        when (requestCode) {
            CAMERA_PERMISSION_REQUEST -> {
                if (grantResults.isNotEmpty() && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                    if (pendingCameraAction) {
                        pendingCameraAction = false
                        takePhoto()
                    }
                } else {
                    methodResult?.error("PERMISSION_DENIED", "Camera permission denied", null)
                    methodResult = null
                }
            }
            STORAGE_PERMISSION_REQUEST -> {
                if (grantResults.isNotEmpty() && grantResults[0] == PackageManager.PERMISSION_GRANTED) {
                    pickImageFromGallery()
                } else {
                    methodResult?.error("PERMISSION_DENIED", "Storage permission denied", null)
                    methodResult = null
                }
            }
        }
    }

    private fun pickImageFromGallery() {
        val intent = Intent(Intent.ACTION_PICK, MediaStore.Images.Media.EXTERNAL_CONTENT_URI)
        intent.type = "image/*"
        startActivityForResult(intent, PICK_IMAGE_REQUEST)
    }

    private fun takePhoto() {
        try {
            val intent = Intent(MediaStore.ACTION_IMAGE_CAPTURE)
            
            // Create temp file for the photo
            val photoFile: File? = try {
                createImageFile()
            } catch (ex: IOException) {
                methodResult?.error("FILE_ERROR", "Could not create file: ${ex.message}", null)
                methodResult = null
                return
            }
            
            photoFile?.also {
                val photoURI: Uri = FileProvider.getUriForFile(
                    this,
                    "com.example.driver_tracking.fileprovider",
                    it
                )
                intent.putExtra(MediaStore.EXTRA_OUTPUT, photoURI)
                
                // Check if camera app is available
                if (intent.resolveActivity(packageManager) != null) {
                    startActivityForResult(intent, TAKE_PHOTO_REQUEST)
                } else {
                    methodResult?.error("NO_CAMERA", "No camera app available", null)
                    methodResult = null
                }
            }
        } catch (e: Exception) {
            methodResult?.error("CAMERA_ERROR", "Error opening camera: ${e.message}", null)
            methodResult = null
        }
    }

    @Throws(IOException::class)
    private fun createImageFile(): File {
        val timeStamp: String = SimpleDateFormat("yyyyMMdd_HHmmss", Locale.getDefault()).format(Date())
        val storageDir: File = cacheDir
        return File.createTempFile(
            "RECEIPT_${timeStamp}_",
            ".jpg",
            storageDir
        ).apply {
            currentPhotoPath = absolutePath
        }
    }

    private fun getPathFromUri(uri: Uri): String? {
        val projection = arrayOf(MediaStore.Images.Media.DATA)
        val cursor = contentResolver.query(uri, projection, null, null, null)
        cursor?.use {
            if (it.moveToFirst()) {
                val columnIndex = it.getColumnIndexOrThrow(MediaStore.Images.Media.DATA)
                return it.getString(columnIndex)
            }
        }
        
        // Fallback: copy to cache
        try {
            val inputStream = contentResolver.openInputStream(uri)
            val file = File(cacheDir, "temp_image_${System.currentTimeMillis()}.jpg")
            inputStream?.use { input ->
                file.outputStream().use { output ->
                    input.copyTo(output)
                }
            }
            return file.absolutePath
        } catch (e: Exception) {
            return null
        }
    }

    override fun onActivityResult(requestCode: Int, resultCode: Int, data: Intent?) {
        super.onActivityResult(requestCode, resultCode, data)
        
        // Check if we already responded
        val currentResult = methodResult
        if (currentResult == null) {
            return
        }
        
        when (requestCode) {
            PICK_IMAGE_REQUEST -> {
                if (resultCode == Activity.RESULT_OK && data != null) {
                    val selectedImage: Uri? = data.data
                    if (selectedImage != null) {
                        val path = getPathFromUri(selectedImage)
                        if (path != null) {
                            currentResult.success(path)
                        } else {
                            currentResult.error("PATH_ERROR", "Could not get image path", null)
                        }
                    } else {
                        currentResult.error("NO_IMAGE", "No image selected", null)
                    }
                } else {
                    currentResult.success(null)
                }
                methodResult = null
            }
            TAKE_PHOTO_REQUEST -> {
                if (resultCode == Activity.RESULT_OK && currentPhotoPath != null) {
                    currentResult.success(currentPhotoPath)
                } else {
                    currentResult.success(null)
                }
                methodResult = null
                currentPhotoPath = null
            }
        }
    }
}
