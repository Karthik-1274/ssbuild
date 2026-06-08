<?php

$unit = $_GET['unit'] ?? '';
$room = $_GET['room'] ?? '';

// $image = "360/$unit/$room.jpg";
$panorama = $_GET['panorama'] ?? '';
?>

<!DOCTYPE html>
<html>

<head>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.css"/>

<script src="https://cdn.jsdelivr.net/npm/pannellum/build/pannellum.js"></script>

<style>

html,body{
    margin:0;
    height:100%;
}

#panorama{
    width:100%;
    height:100vh;
}
.pnlm-container {
    cursor: crosshair; /* Or 'default', 'pointer', etc. */
}
</style>

</head>

<body>

<div id="panorama"></div>
<script>
const viewer = pannellum.viewer('panorama', {
    "type": "equirectangular",
    "panorama": "<?php echo $panorama; ?>",
    "autoLoad": true,
    "draggable": false,    // 👈 THIS IS KEY: Stops the "fighting"
    "mouseZoom": true,    // Disable zoom to keep the rotation ratio 1:1
    "hfov": 100,           // Standard view for 360 images
    "showControls": false  // Cleaner look for your custom interaction
});
</script>
<script>
const pano = document.getElementById("panorama");
let targetYaw = 0;
let targetPitch = 0; // 👈 New: Track vertical target

function updateTarget(clientX, clientY) {
    const width = window.innerWidth;
    const height = window.innerHeight;

    // Horizontal: 0% to 100% -> -180 to 180
    const xPercent = clientX / width;
    targetYaw = (xPercent * 360) - 180;

    // Vertical: 0% (top) to 100% (bottom) -> 85 to -85
    // We flip the math (1 - percent) because mouse 0 is the top of the screen
    const yPercent = clientY / height;
    targetPitch = ((1 - yPercent) * 170) - 85; 
}

window.addEventListener("mousemove", function(e) {
    updateTarget(e.clientX, e.clientY);
});

window.addEventListener("touchmove", function(e) {
    updateTarget(e.touches[0].clientX, e.touches[0].clientY);
});

function animate() {
    const currentYaw = viewer.getYaw();
    const currentPitch = viewer.getPitch(); // 👈 Get current vertical

    if (typeof currentYaw !== 'undefined' && typeof currentPitch !== 'undefined') {
        // --- Handle Horizontal (Yaw) ---
        let deltaYaw = targetYaw - currentYaw;
        if (deltaYaw > 180) deltaYaw -= 360;
        if (deltaYaw < -180) deltaYaw += 360;
        const newYaw = currentYaw + (deltaYaw * 0.15);

        // --- Handle Vertical (Pitch) ---
        let deltaPitch = targetPitch - currentPitch;
        const newPitch = currentPitch + (deltaPitch * 0.15);

        // Update the viewer with both values
        // setYawPitchRoll(yaw, pitch, roll, animated)
        viewer.setYaw(newYaw, false);
        viewer.setPitch(newPitch, false);
    }
    
    requestAnimationFrame(animate);
}

animate();
</script>
</body>
</html>