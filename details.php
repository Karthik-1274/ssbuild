<?php
// $type = $_GET['type'] ?? '';
// $unitName = $_GET['unitName'] ?? '';
$type = $_GET['type'] ?? '';
$unitName = $_GET['unitName'] ?? '';
$floor = $_GET['floor'] ?? '';

// 🔥 FIX HERE
if (strpos($type, "typical") !== false && $floor) {
    $unitName = $floor . $unitName;
}
include 'data/image_map.php';
include 'data/details_map.php';
include 'data/room_map.php';
include 'data/flat_templates.php';
include 'data/room_templates.php';
// Get image
$image = $image_map[$type][$unitName] ?? 'default.png';

// Get details
$details = $details_map[$type]['flats'][$unitName] ?? null;


$blockName = ucfirst(str_replace(["1st", "typical"], "", $type));

// $floorText = (strpos($type, "1st") !== false) 
//   ? "1st Floor" 
//   : "Typical Floor";
// $floor = $_GET['floor'] ?? '';

$floorNumber = floor($unitName / 100);

// ordinal suffix (1st, 2nd, 3rd...)
function getSuffix($n)
{
    if ($n % 10 == 1 && $n % 100 != 11) return "st";
    if ($n % 10 == 2 && $n % 100 != 12) return "nd";
    if ($n % 10 == 3 && $n % 100 != 13) return "rd";
    return "th";
}

$floorText = $floorNumber . getSuffix($floorNumber) . " Floor";

$title = $blockName . " | " . $floorText . " | " . $unitName;
?>
<?php include 'header.php'; ?>
<style>
    html,
    body {
        margin: 0;
        background-color: #f0e1d1;
        padding: 0;
        height: 100%;
        /* overflow: hidden; */
    }

    .image-container {
        width: 100vw;
        height: 100vh;
        /* overflow: hidden; */
        /* object-fit: contain; */
        transform: scale(0.80);
        transform-origin: center center;
    }

    .image-container img {
        width: 100%;
        height: 100%;
        display: block;
        transform: rotate(360deg);
    }

    #floating-share .fs-link {
        background: #25150d !important;
    }

    #menu-item-146 {
        display: block !important;
    }


    .project-card {
        position: fixed;
        /* Changed from absolute to fixed */
        bottom: 20px;
        /* Bottom of viewport */
        right: 20px;
        /* Right of viewport */
        background: linear-gradient(135deg, #2c1810 0%, #1a0f08 100%);
        color: #fff;
        border-radius: 20px;
        width: 400px;
        /* Fixed width */
        font-family: 'Roboto';
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
        border: 2px solid #c7a785;
        z-index: 1002;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .card-header {
        background: linear-gradient(135deg, #c7a785 0%, #b8956f 100%);
        color: #2c1810;
        padding: 3px 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .card-header:hover {
        background: linear-gradient(135deg, #d4b893 0%, #c5a27d 100%);
    }

    .card-title {
        font-size: 1.1rem;
        font-weight: bold;
        margin: 0;
    }

    .toggle-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #2c1810;
        cursor: pointer;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .toggle-btn:hover {
        background: rgba(44, 24, 16, 0.1);
        transform: scale(1.1);
    }

    .card-content {
        padding: 10px;
        transition: all 0.4s ease;
        /*       max-height: 300px; */
        opacity: 1;
    }

    .card-content.collapsed {
        max-height: 0;
        padding: 0 2rem;
        opacity: 0;
        overflow: hidden;
    }

    .project-title {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: #c7a785;
    }

    .project-location {
        font-size: 1rem;
        margin-bottom: 0.8rem;
        color: #e6d4c1;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .location-icon {
        font-size: 0.9rem;
    }

    .project-tagline {
        font-size: 1rem;
        font-style: italic;
        margin-bottom: 0.5rem;
        color: #d4b893;
        font-weight: 500;
    }

    .project-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-item {
        text-align: left;
        padding: 5px 15px;
    }

    .stat-number {
        font-size: 15px;
        font-weight: bold;
        color: #c7a785;
        display: block;
    }

    .stat-label {
        font-size: 15px;
        color: #b8a898;
        margin-top: 0.3rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-divider {
        width: 1px;
        height: 45px;
        background: linear-gradient(to bottom, transparent, #c7a785, transparent);
        opacity: 0.6;
    }

    .card-footer {
        padding: 5px;
        border-top: 1px solid rgba(199, 167, 133, 0.2);
        margin-top: 0.5rem;
    }

    .feature-pills {
        display: flex;
        flex-wrap: wrap;
    }

    .pill {
        background: rgba(199, 167, 133, 0.2);
        color: #c7a785;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.75rem;
        border: 1px solid rgba(199, 167, 133, 0.3);
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {


        /* ✅ RESPONSIVE PROJECT CARD */
        .project-card {
            bottom: 10px;
            right: 10px;
            left: 10px;
            /* Full width on mobile */
            width: auto;
            /* Auto width on mobile */
        }

        .card-content {
            padding: 1.5rem;
        }

        .project-stats {
            gap: 1rem;
        }

        .stat-number {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 480px) {


        .project-title {
            font-size: 1.2rem;
        }

        .project-stats {
            flex-direction: column;
            gap: 1rem;
        }

        .stat-divider {
            width: 100%;
            height: 1px;
            background: linear-gradient(to right, transparent, #c7a785, transparent);
        }

        .card-content {
            padding: 1rem;
        }
    }

    .spec-list {
        margin-top: 10px;
    }

    .spec-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        padding: 3px 0;
        border-bottom: 1px solid rgba(199, 167, 133, 0.2);
    }

    .spec-row label {
        color: #c7a785;
        font-weight: bold;
    }

    .flat-wrapper {
        position: relative;
        width: fit-content;
        margin: auto;
    }

    .room-hotspot {
        position: absolute;
        border: 2px solid rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.08);
        cursor: pointer;
        transition: 0.3s ease;
        border-radius: 8px;
    }

    .room-hotspot:hover {
        background: rgba(255, 215, 0, 0.25);
        border-color: gold;
        transform: scale(1.02);
    }

    .room-tooltip {
        position: absolute;
        background: #2c1810;
        color: #fff;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 14px;
        pointer-events: none;
        display: none;
        z-index: 9999;
        border: 1px solid #c7a785;
    }
</style>
<?php

// $template = null;
// $rooms = [];

// if(isset($flat_templates[$type][$unitName])){

//     $template =
//     $flat_templates[$type][$unitName];

//     $rooms =
//     $room_templates[$template];
// }
$rooms = [];

/*
-----------------------------------
FIRST PRIORITY:
DIRECT ROOM MAP
(Unique floors)
-----------------------------------
*/

if(isset($room_map[$type][$unitName])){

    $rooms =
    $room_map[$type][$unitName];

}

/*
-----------------------------------
SECOND PRIORITY:
TEMPLATE SYSTEM
(Typical floors)
-----------------------------------
*/

elseif(isset($flat_templates[$type][$unitName])){

    $template =
    $flat_templates[$type][$unitName];

    $rooms =
    $room_templates[$template];

}
?>
<div class="image-container">

    <div class="flat-wrapper">

        <img class="image-fluid"
            src="<?php echo $image; ?>">

        
            <?php if (!empty($rooms)): ?>

            <svg class="room-svg"
                viewBox="0 0 1600 900">

                
                    <?php foreach ($rooms as $room => $data): ?>

                    <polygon

                        class="room-polygon"

                        points="<?php echo $data['polygon']; ?>"

                        data-room="<?php echo ucfirst($room); ?>"

                        data-url="360-view.php?panorama=<?php echo urlencode($data['panorama']); ?>" />

                <?php endforeach; ?>

            </svg>

        <?php endif; ?>

        <div class="room-tooltip" id="roomTooltip"></div>

    </div>

</div>
<!-- <div class="image-container">

    <div class="flat-wrapper">

        <img class="image-fluid"
             src="<?php echo $image; ?>">

        <?php if (isset($room_map[$unitName])): ?>

            <?php foreach ($room_map[$unitName] as $room => $data): ?>

                <div class="room-hotspot"

                    data-room="<?php echo ucfirst($room); ?>"

                    data-url="360-view.php?unit=<?php echo $unitName; ?>&room=<?php echo $room; ?>"

                    style="
                        top:<?php echo $data['top']; ?>;
                        left:<?php echo $data['left']; ?>;
                        width:<?php echo $data['width']; ?>;
                        height:<?php echo $data['height']; ?>;
                    "

                ></div>

            <?php endforeach; ?>

        <?php endif; ?>

        <div class="room-tooltip" id="roomTooltip"></div>

    </div>

</div> -->
<!-- <?php if ($details): ?> -->
<!-- <p><?php echo $details['info']; ?></p> -->
<!-- <p><?php echo $details['specs']; ?></p> -->
<!-- <p><?php echo implode(", ", $details['specs']); ?></p>
<?php endif; ?> -->
<div class="project-card" id="projectCard">

    <div class="card-header" onclick="toggleCard()">
        <h3 class="card-title"><?php echo $title; ?></h3>
        <button class="toggle-btn" id="toggleBtn">−</button>
    </div>

    <div class="card-content" id="cardContent">

        <div class="project-title">
            <?php echo $details['info']; ?>
        </div>

        <h4 style="color:#c7a785; margin:10px 0;">Specifications</h4>

        <div class="spec-list">
            <?php foreach ($details['specs'] as $spec): ?>
                <div class="spec-row"><?php echo $spec; ?></div>
            <?php endforeach; ?>
        </div>

    </div>

</div>
<script type="text/javascript" src="https://ssbuilders.in/Indraprastha.ar/wp-content/themes/builderstheme/js/blockdetails.js?ver=1" id="blockdetails.js-js"></script>

<script>
    const tooltip = document.getElementById("roomTooltip");

    document.querySelectorAll(".room-polygon").forEach(room => {

        room.addEventListener("mousemove", function(e) {

            tooltip.style.display = "block";

            tooltip.innerHTML =
                this.dataset.room +
                "<br><small>Click to view 360°</small>";

            tooltip.style.left =
                (e.pageX + 15) + "px";

            tooltip.style.top =
                (e.pageY - 20) + "px";

        });

        room.addEventListener("mouseleave", function() {

            tooltip.style.display = "none";

        });

        room.addEventListener("click", function() {

            window.location.href =
                this.dataset.url;

        });

    });
</script>
<style>
    .room-svg {
        position: absolute;
        top: 0;
        left: 0;

        width: 100%;
        height: 100%;

        z-index: 5;
    }

    .room-polygon {
        fill: rgba(255, 255, 255, 0.05);

        stroke: #ffffff;

        stroke-width: 2;

        cursor: pointer;

        transition: 0.3s ease;
    }

    .room-polygon:hover {

        fill: rgba(255, 215, 0, 0.35);

        stroke: gold;

        stroke-width: 3;
    }
</style>
<!-- <script>

const tooltip = document.getElementById("roomTooltip");

document.querySelectorAll(".room-hotspot").forEach(hotspot => {

    hotspot.addEventListener("mousemove", function(e){

        tooltip.style.display = "block";

        tooltip.innerHTML =
            this.dataset.room +
            "<br><small>Click to view 360°</small>";

        tooltip.style.left = (e.pageX + 15) + "px";
        tooltip.style.top  = (e.pageY - 20) + "px";

    });

    hotspot.addEventListener("mouseleave", function(){

        tooltip.style.display = "none";

    });

    hotspot.addEventListener("click", function(){

        window.location.href = this.dataset.url;

    });

});

</script> -->