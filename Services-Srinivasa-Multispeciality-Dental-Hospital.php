<?php include 'header.php'; ?>

<section class="service_section_hero">
    <div class="container">
        <div class="service_section_hero_content">
            <div class="service_section_small_title">→ OUR SERVICES ←</div>
            <h1 class="service_section_hero_title">
                Complete Dental Care <br>
                for <span>You & Your Family</span>
            </h1>
            <p class="service_section_hero_text">
                We offer a wide range of advanced dental treatments designed to keep your smile healthy, beautiful, and confident for a lifetime.
            </p>

            <div class="service_section_hero_features ">
                <span>Advanced Technology</span>
                <span>Expert Care</span>
                <span>Gentle Treatment</span>
            </div>


        </div>
    </div>
</section>




<?php
$newServices = [
    [
        'number' => '01',
        'title' => 'Root Canal',
        'icon' => 'root-canal.png',
        'description' => 'A root canal is a dental procedure that removes infected tissue from inside a tooth to relieve pain and save the tooth.',
        'link' => 'Root-Canal-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '02',
        'title' => 'Dental Braces',
        'icon' => 'braces.png',
        'description' => 'Dental braces are orthodontic devices used to align and straighten teeth, improving dental health and appearance.',
        'link' => 'Dental-Braces-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '03',
        'title' => 'Dental Implants',
        'icon' => 'dentalimplants_new.png',
        'description' => 'Dental implants are artificial tooth roots placed in the jawbone to support and anchor replacement teeth or bridges.',
        'link' => 'Dental-Implants-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '04',
        'title' => 'Tooth Crowns & Bridges',
        'icon' => 'dental-bridge.png',
        'description' => 'Tooth crowns and bridges are restorative dental solutions used to restore damaged teeth and replace missing ones, improving both function and appearance.',
        'link' => 'Dentalcrown-Bridge-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '05',
        'title' => 'Teeth Filling',
        'icon' => 'tooth-filling.png',
        'description' => 'A teeth filling is a dental procedure to restore the function and integrity of a damaged tooth by filling cavities with materials like composite resin or amalgam.',
        'link' => 'Teeth-Filling-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '06',
        'title' => 'Dentures',
        'icon' => 'dental-implant.png',
        'description' => 'Dentures are removable prosthetic devices designed to replace missing teeth and restore function and appearance to the mouth.',
        'link' => 'Dentaldentures-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '07',
        'title' => 'Teeth Scaling',
        'icon' => 'scaling.png',
        'description' => 'Teeth scaling is a dental procedure that removes plaque and tartar buildup from the tooth surfaces and below the gum line to maintain oral health.',
        'link' => 'Teeth-Scaling-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '08',
        'title' => 'Tooth Extraction',
        'icon' => 'tooth-extraction.png',
        'description' => 'Tooth extraction is the removal of a tooth from its socket in the jawbone, often due to decay, damage, or crowding.',
        'link' => 'Tooth-Extraction-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '09',
        'title' => 'Clear Aligners',
        'icon' => 'CLEAR_ALIGNERS.png',
        'description' => 'Clear aligners are transparent, custom trays that straighten teeth by gradually shifting them into proper alignment.',
        'link' => 'Invisalign-aligners-In-Kakinada.php'
    ],
    [
        'number' => '10',
        'title' => 'Teeth Whitening',
        'icon' => 'teeth_whitening.png',
        'description' => "Teeth whitening is a cosmetic procedure that lightens the color of teeth to enhance their brightness and improve your smile's appearance.",
        'link' => 'Teeth-Whitning-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '11',
        'title' => 'Smile Makeover',
        'icon' => 'Smile_Makeover.png',
        'description' => 'A smile makeover is a comprehensive cosmetic dental treatment designed to enhance the overall appearance of your smile through a combination of procedures.',
        'link' => 'Smile-Makeover-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '12',
        'title' => 'Full Mouth Restoration',
        'icon' => 'denture.png',
        'description' => 'Full mouth restoration is a comprehensive dental treatment that repairs and rebuilds the entire mouth to restore function, health, and aesthetics.',
        'link' => 'Fullmouthrestrotion-Treatment-In-Kakinada.php'
    ],
    [
        'number' => '13',
        'title' => 'Aligner',
        'icon' => 'aligners.png',
        'description' => 'Aligners are custom-designed dental appliances that gradually move teeth into the desired position, helping improve teeth alignment and create a confident smile.',
        'link' => 'aligners.php'
    ]
];
?>

<section class="new-service-section">

    <div class="container">

        <!-- Section Heading -->
        <div class="new-service-heading-wrap text-center">

            <h2 class="new-service-heading">
                Our Dental Services
            </h2>

            <p>
                World-class treatments for healthy,
                beautiful smiles.
            </p>

        </div>

        <!-- Dental Services -->
        <div class="row g-4 justify-content-center">

            <?php foreach ($newServices as $service): ?>

                <div class="col-12 col-sm-6 col-lg-3 d-flex">

                    <article class="new-service-card w-100">

                        <!-- Service Number -->
                        <span class="new-service-number">
                            <?= htmlspecialchars($service['number']); ?>
                        </span>

                        <!-- Round Dental Icon -->
                        <div class="new-service-icon">

                            <img
                                src="./assets/img/icons/<?= htmlspecialchars($service['icon']); ?>"
                                alt="<?= htmlspecialchars($service['title']); ?>"
                                loading="lazy"
                            >

                        </div>

                        <!-- Service Title -->
                        <h4 class="new-service-title">
                            <?= htmlspecialchars($service['title']); ?>
                        </h4>

                        <!-- Gold Divider -->
                        <div class="new-service-divider">

                            <span></span>

                            <svg viewBox="0 0 40 44"
                                 fill="none"
                                 aria-hidden="true">

                                <path
                                    d="M20 7 C12 -1 2 3 3 15
                                       C4 22 8 24 9 33
                                       C10 43 15 43 17 34
                                       L19 28 Q20 25 21 28
                                       L23 34 C25 43 30 43 31 33
                                       C32 24 36 22 37 15
                                       C38 3 28 -1 20 7Z"
                                    stroke="currentColor"
                                    stroke-width="2.8"
                                    stroke-linejoin="round"
                                />

                            </svg>

                            <span></span>

                        </div>

                        <!-- Service Description -->
                        <p class="new-service-description">
                            <?= htmlspecialchars($service['description']); ?>
                        </p>

                        <!-- Learn More Button -->
                        <a
                            href="<?= htmlspecialchars($service['link']); ?>"
                            class="new-service-btn"
                            aria-label="Learn more about <?= htmlspecialchars($service['title']); ?>"
                        >
                            LEARN MORE
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <!-- Bottom Green Gold Curve -->
                        <svg class="new-service-card-curve"
                             viewBox="0 0 300 75"
                             preserveAspectRatio="none"
                             aria-hidden="true">

                            <path
                                d="M0 75 Q245 75 300 0 V75Z"
                                fill="#06452b"
                            />

                            <path
                                d="M0 75 Q245 75 300 0"
                                fill="none"
                                stroke="#d6b567"
                                stroke-width="7"
                            />

                        </svg>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

        <!-- Appointment CTA Section -->
        <div class="new-service-cta">

            <div class="row align-items-center g-4">

                <!-- CTA Heading -->
                <div class="col-12 col-lg-3">

                    <h3 class="new-service-cta-title">
                        Ready for a Healthier Smile?
                    </h3>

                    <p class="new-service-cta-description">
                        Book your appointment today
                        and experience the difference.
                    </p>

                </div>

                <!-- CTA Features -->
                <div class="col-12 col-lg-6">

                    <div class="row g-3">

                        <div class="col-6 col-md-3">
                            <div class="new-service-cta-feature">

                                <i class="bi bi-person-check"></i>

                                <p>
                                    Expert<br>
                                    Doctors
                                </p>

                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="new-service-cta-feature">

                                <i class="bi bi-cpu"></i>

                                <p>
                                    Advanced<br>
                                    Technology
                                </p>

                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="new-service-cta-feature">

                                <i class="bi bi-heart-pulse"></i>

                                <p>
                                    Painless<br>
                                    Treatment
                                </p>

                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <div class="new-service-cta-feature">

                                <i class="bi bi-emoji-smile"></i>

                                <p>
                                    Comfortable<br>
                                    Environment
                                </p>

                            </div>
                        </div>

                    </div>

                </div>

                <!-- CTA Buttons -->
                <div class="col-12 col-lg-3">

                    <a
                        href="Appointment-Srinivasa-Dental-Hospital.php"
                        class="new-service-btn-gold w-100 mb-3"
                    >
                        BOOK APPOINTMENT
                    </a>

                    <a
                        href="Contact-Srinivasa-Multispeciality-Dental-Hospital.php"
                        class="new-service-btn-outline w-100"
                    >
                        <i class="bi bi-telephone me-2"></i>
                        CALL US NOW
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<?php include 'footer.php'; ?>