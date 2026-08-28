Add-Type -AssemblyName System.Drawing
$imagePath = "C:/Users/user/.gemini/antigravity/brain/064dc70b-edd6-4dc5-a69a-4e1968b82c4b/uploaded_image_1766909127371.png"
$bitmap = [System.Drawing.Bitmap]::FromFile($imagePath)
$color = $bitmap.GetPixel(50, 50)
$hex = "#{0:X2}{1:X2}{2:X2}" -f $color.R, $color.G, $color.B
Write-Output $hex
