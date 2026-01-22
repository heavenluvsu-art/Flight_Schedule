<?php include 'includes/header.php'; ?>

<main>
<?php
$flights = [
    // DOMESTIC – Asia/Manila
    [
        "flightNo" => "PR 101",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "CEB",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-02-01 08:00",
        "duration" => 90,
        "type" => "domestic",
        "image" => "img/cebu.png"
    ],
    [
        "flightNo" => "5J 234",
        "airline" => "Cebu Pacific",
        "from" => "MNL",
        "to" => "DVO",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-02-01 09:30",
        "duration" => 120,
        "type" => "domestic",
        "image" => "img/davao.png"
    ],
    [
        "flightNo" => "Z2 890",
        "airline" => "AirAsia PH",
        "from" => "MNL",
        "to" => "ILO",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-02-01 11:00",
        "duration" => 75,
        "type" => "domestic",
        "image" => "img/ilo.png"
    ],
    [
        "flightNo" => "PR 412",
        "airline" => "Philippine Airlines",
        "from" => "CEB",
        "to" => "PPS",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-02-01 13:00",
        "duration" => 80,
        "type" => "domestic",
        "image" => "img/palawan.png"
    ],
    [
        "flightNo" => "5J 991",
        "airline" => "Cebu Pacific",
        "from" => "CRK",
        "to" => "BCD",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-02-01 15:30",
        "duration" => 85,
        "type" => "domestic",
        "image" => "img/bacolod.png"
    ],

    // INTERNATIONAL
    [
        "flightNo" => "PR 426",
        "airline" => "Philippine Airlines",
        "from" => "MNL",
        "to" => "NRT",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "dep" => "2026-02-02 07:00",
        "duration" => 270,
        "type" => "international",
        "image" => "img/japan.png"
    ],
    [
        "flightNo" => "SQ 915",
        "airline" => "Singapore Airlines",
        "from" => "MNL",
        "to" => "SIN",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Singapore",
        "dep" => "2026-02-02 10:00",
        "duration" => 230,
        "type" => "international",
        "image" => "img/singaport.png"
    ],
    [
        "flightNo" => "JL 78",
        "airline" => "Japan Airlines",
        "from" => "MNL",
        "to" => "HND",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "dep" => "2026-02-02 13:00",
        "duration" => 260,
        "type" => "international",
        "image" => "img/japans.png"
    ],
    [
        "flightNo" => "CX 902",
        "airline" => "Cathay Pacific",
        "from" => "MNL",
        "to" => "HKG",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Hong_Kong",
        "dep" => "2026-02-02 16:00",
        "duration" => 150,
        "type" => "international",
        "image" => "img/hk.png"
    ],
    [
        "flightNo" => "KE 624",
        "airline" => "Korean Air",
        "from" => "MNL",
        "to" => "ICN",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Seoul",
        "dep" => "2026-02-02 19:00",
        "duration" => 240,
        "type" => "international",
        "image" => "img/kor.png"
    ]
];

$internationalFlights = [];
$domesticFlights = [];

foreach ($flights as $flight) {
    if ($flight['type'] === 'international') {
        $internationalFlights[] = $flight;
    } else {
        $domesticFlights[] = $flight;
    }
}

?>

<section class="grid">

<!-- INTERNATIONAL FLIGHTS -->
<h2 class="section-title">International Flights</h2>

<?php foreach ($internationalFlights as $flight): 

    $dep = new DateTime($flight["dep"], new DateTimeZone($flight["originTZ"]));
    $arr = clone $dep;
    $arr->add(new DateInterval("PT{$flight['duration']}M"));
    $arr->setTimezone(new DateTimeZone($flight["destTZ"]));

    $duration = $dep->diff($arr);
?>
    <div class="card <?= $flight['type']; ?>">
        <img src="<?= $flight['image']; ?>" alt="Flight Image">

        <h3><?= $flight["flightNo"]; ?></h3>
        <p><strong><?= $flight["airline"]; ?></strong></p>
        <p><?= $flight["from"]; ?> → <?= $flight["to"]; ?></p>

        <p>Departure:<br>
            <?= $dep->format("M d, Y h:i A"); ?><br>
            <small><?= $flight["originTZ"]; ?></small>
        </p>

        <p>Arrival:<br>
            <?= $arr->format("M d, Y h:i A"); ?><br>
            <small><?= $flight["destTZ"]; ?></small>
        </p>

        <p class="duration">
            Duration: <?= $duration->h; ?>h <?= $duration->i; ?>m
        </p>
    </div>
<?php endforeach; ?>


<!-- DOMESTIC FLIGHTS -->
<h2 class="section-title">Domestic Flights</h2>

<?php foreach ($domesticFlights as $flight): 

    $dep = new DateTime($flight["dep"], new DateTimeZone("Asia/Manila"));
    $arr = clone $dep;
    $arr->add(new DateInterval("PT{$flight['duration']}M"));

    $duration = $dep->diff($arr);
?>
    <div class="card <?= $flight['type']; ?>">
        <img src="<?= $flight['image']; ?>" alt="Flight Image">

        <h3><?= $flight["flightNo"]; ?></h3>
        <p><strong><?= $flight["airline"]; ?></strong></p>
        <p><?= $flight["from"]; ?> → <?= $flight["to"]; ?></p>

        <p>Departure:<br>
            <?= $dep->format("M d, Y h:i A"); ?><br>
            <small>Asia/Manila</small>
        </p>

        <p>Arrival:<br>
            <?= $arr->format("M d, Y h:i A"); ?><br>
            <small>Asia/Manila</small>
        </p>

        <p class="duration">
            Duration: <?= $duration->h; ?>h <?= $duration->i; ?>m
        </p>
    </div>
<?php endforeach; ?>
<?php
$timezones = [
    "New York (USA)" => "America/New_York",
    "London (UK)" => "Europe/London",
    "Tokyo (Japan)" => "Asia/Tokyo"
];
?>

<section class="other-timezones">
    <h2 class="section-title">Other Timezones</h2>

    <div class="timezone-grid">
        <?php foreach ($timezones as $city => $tz): 
            $time = new DateTime("now", new DateTimeZone($tz));
        ?>
            <div class="timezone-card">
                <h4><?= $city; ?></h4>
                <p><?= $time->format("h:i A"); ?></p>
                <small><?= $tz; ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</section>


<?php include 'includes/footer.php'; ?>
</section>
