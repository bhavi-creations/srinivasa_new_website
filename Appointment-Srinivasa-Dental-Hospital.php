<?php include 'header.php'; ?>


    <section class="apointment_section_hero">
        <div class="container">
            <h1 class="apointment_section_hero_title">
                BOOK YOUR <br><span>APPOINTMENT</span>
            </h1>

            <p class="apointment_section_hero_text">
                We’re here to keep your smile healthy and beautiful.
            </p>

            <div class="apointment_section_hero_features">
                <div class="apointment_section_hero_feature">
                    <i class="bi bi-calendar-check"></i> Easy<br>Booking
                </div>
                <div class="apointment_section_hero_feature">
                    <i class="bi bi-clock"></i> Quick<br>Confirmation
                </div>
                <div class="apointment_section_hero_feature">
                    <i class="bi bi-shield-check"></i> Safe &<br>Hygienic
                </div>
                <div class="apointment_section_hero_feature">
                    <i class="bi bi-emoji-smile"></i> Personalized<br>Care
                </div>
            </div>
        </div>
    </section>

    <!-- <section class="apointment_section_main">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="apointment_section_form_card">
                        <div class="apointment_section_form_heading">
                            <i class="bi bi-calendar3"></i>
                            <div>
                                <h2>BOOK AN APPOINTMENT</h2>
                                <p class="mb-0">Fill in your details and we’ll take care of the rest.</p>
                            </div>
                        </div>

                    <form action="appointment_mail.php" method="POST">

    <label class="apointment_section_label">Full Name <span>*</span></label>
    <div class="apointment_section_input_group">
        <i class="bi bi-person"></i>
        <input type="text" name="full_name" class="apointment_section_input" placeholder="Enter your full name" required>
    </div>

    <label class="apointment_section_label">Phone Number <span>*</span></label>
    <div class="apointment_section_input_group">
        <i class="bi bi-telephone"></i>
        <input type="text" name="phone" class="apointment_section_input" placeholder="Enter your phone number" required>
    </div>

    <label class="apointment_section_label">Email Address</label>
    <div class="apointment_section_input_group">
        <i class="bi bi-envelope"></i>
        <input type="email" name="email" class="apointment_section_input" placeholder="Enter your email address">
    </div>

    <div class="row">
        <div class="col-md-6">
            <label class="apointment_section_label">Select Date <span>*</span></label>
            <div class="apointment_section_input_group">
                <i class="bi bi-calendar-event"></i>
                <input type="date" name="appointment_date" class="apointment_section_input" required>
            </div>
        </div>

        <div class="col-md-6">
            <label class="apointment_section_label">Select Time <span>*</span></label>
            <div class="apointment_section_input_group">
                <i class="bi bi-clock"></i>
                <input type="time" name="appointment_time" class="apointment_section_input" required>
            </div>
        </div>
    </div>

    <label class="apointment_section_label">Message (Optional)</label>
    <div class="apointment_section_input_group">
        <i class="bi bi-pencil"></i>
        <textarea name="message" class="apointment_section_textarea" placeholder="Tell us about your concern"></textarea>
    </div>

    <button type="submit" class="apointment_section_submit">
        <i class="bi bi-calendar-event me-2"></i> BOOK APPOINTMENT
    </button>

</form>
                    
                    
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="apointment_section_why_card">
                        <h3>WHY BOOK WITH US?</h3>

                        <div class="apointment_section_why_item">
                            <i class="bi bi-person-heart"></i> Experienced & Caring Doctors
                        </div>
                        <div class="apointment_section_why_item">
                            <i class="bi bi-lightbulb"></i> Advanced Technology
                        </div>
                        <div class="apointment_section_why_item">
                            <i class="bi bi-cup-hot"></i> Comfortable & Relaxing Environment
                        </div>
                        <div class="apointment_section_why_item">
                            <i class="bi bi-clock-history"></i> Convenient Scheduling
                        </div>
                        <div class="apointment_section_why_item mb-0">
                            <i class="bi bi-shield-check"></i> Personalized Treatment Plans
                        </div>
                    </div>

                    <div class="apointment_section_help_card">
                        <h3>NEED HELP?</h3>
                        <p>Our friendly team is here to assist you.</p>

                        <div class="apointment_section_contact_item">
                            <i class="bi bi-telephone"></i> +919290019948
                        </div>
                        <div class="apointment_section_contact_item">
                            <i class="bi bi-envelope"></i>  srinivasadentalkakinada@gmail.com
                        </div>
                        <div class="apointment_section_contact_item">
                            <i class="bi bi-clock"></i>
                            <span> Mon - Sat: 9:00 AM - 8:30 PM  <br>   Sunday: 9:00 AM - 1:00 PM  </span>
                        </div>
                    </div>

                    <div class="apointment_section_walkin_card">
                        <i class="bi bi-heart-pulse"></i>
                        <div>
                            <h4>WALK-INS WELCOME!</h4>
                            <p class="mb-0">Prefer to visit us directly? Walk in anytime during our working hours.</p>
                        </div>
                    </div>
                </div>
            </div>

        
        </div>
    </section> -->



<section class="new-appointment-section">

    <div class="container">

        <div class="row g-4 align-items-stretch">

            <!-- LEFT SIDE APPOINTMENT FORM -->
            <div class="col-12 col-lg-7">

                <div class="new-appointment-form-card">

                    <!-- Appointment Heading -->
                    <div class="new-appointment-header">

                        <div class="new-appointment-heading-icon">
                            <i class="bi bi-calendar3"></i>
                        </div>

                        <div class="new-appointment-heading-content">

                            <div class="new-appointment-subtitle">
                                BOOK AN
                                <span></span>
                            </div>

                            <h2 class="new-appointment-title">
                                Appointment
                            </h2>

                            <p class="new-appointment-description">
                                Fill in your details and we'll take
                                care of the rest.
                            </p>

                        </div>

                        <!-- Decorative Calendar Image -->
                        <!-- <img
                            src="assets/img/appointment-calendar.png"
                            alt=""
                            class="new-appointment-calendar-image"
                        > -->

                    </div>


                    <!-- APPOINTMENT FORM -->
                    <form
                        action="appointment-submit.php"
                        method="POST"
                        class="new-appointment-form"
                    >

                        <!-- Full Name -->
                        <div class="mb-3">

                            <label
                                for="appointmentName"
                                class="new-appointment-label"
                            >
                                Full Name <span>*</span>
                            </label>

                            <div class="new-appointment-input-wrap">

                                <i class="bi bi-person"></i>

                                <input
                                    type="text"
                                    id="appointmentName"
                                    name="name"
                                    class="form-control"
                                    placeholder="Enter your full name"
                                    autocomplete="name"
                                    required
                                >

                            </div>

                        </div>


                        <!-- Phone Number -->
                        <div class="mb-3">

                            <label
                                for="appointmentPhone"
                                class="new-appointment-label"
                            >
                                Phone Number <span>*</span>
                            </label>

                            <div class="new-appointment-input-wrap">

                                <i class="bi bi-telephone"></i>

                                <input
                                    type="tel"
                                    id="appointmentPhone"
                                    name="phone"
                                    class="form-control"
                                    placeholder="Enter your phone number"
                                    autocomplete="tel"
                                    required
                                >

                            </div>

                        </div>


                        <!-- Email Address -->
                        <div class="mb-3">

                            <label
                                for="appointmentEmail"
                                class="new-appointment-label"
                            >
                                Email Address <span>*</span>
                            </label>

                            <div class="new-appointment-input-wrap">

                                <i class="bi bi-envelope"></i>

                                <input
                                    type="email"
                                    id="appointmentEmail"
                                    name="email"
                                    class="form-control"
                                    placeholder="Enter your email address"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                        </div>


                        <!-- Date & Time -->
                        <div class="row g-3 mb-3">

                            <!-- Select Date -->
                            <div class="col-12 col-sm-6">

                                <label
                                    for="appointmentDate"
                                    class="new-appointment-label"
                                >
                                    Select Date <span>*</span>
                                </label>

                                <div class="new-appointment-input-wrap">

                                    <i class="bi bi-calendar-event"></i>

                                    <input
                                        type="date"
                                        id="appointmentDate"
                                        name="appointment_date"
                                        class="form-control"
                                        required
                                    >

                                </div>

                            </div>


                            <!-- Select Time -->
                            <div class="col-12 col-sm-6">

                                <label
                                    for="appointmentTime"
                                    class="new-appointment-label"
                                >
                                    Select Time <span>*</span>
                                </label>

                                <div class="new-appointment-input-wrap">

                                    <i class="bi bi-clock"></i>

                                    <select
                                        id="appointmentTime"
                                        name="appointment_time"
                                        class="form-select"
                                        required
                                        disabled
                                    >

                                        <option value="" selected>
                                            Select Date First
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <!-- Message -->
                        <div class="mb-4">

                            <label
                                for="appointmentMessage"
                                class="new-appointment-label"
                            >
                                Message (Optional)
                            </label>

                            <div class="new-appointment-input-wrap new-appointment-textarea">

                                <i class="bi bi-pencil"></i>

                                <textarea
                                    id="appointmentMessage"
                                    name="message"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Tell us about your concern"
                                ></textarea>

                            </div>

                        </div>


                        <!-- Book Appointment Button -->
                        <button
                            type="submit"
                            class="new-appointment-submit-btn w-100"
                        >

                            <i class="bi bi-calendar-check"></i>

                            <span>BOOK APPOINTMENT</span>

                            <i class="bi bi-arrow-right"></i>

                        </button>

                    </form>


                    <!-- Bottom Decorative Gold Curve -->
                    <svg
                        class="new-appointment-form-curve"
                        viewBox="0 0 600 80"
                        preserveAspectRatio="none"
                        aria-hidden="true"
                    >

                        <defs>

                            <linearGradient id="appointmentFormGold">

                                <stop offset="0%" stop-color="#a98035"/>

                                <stop offset="30%" stop-color="#fff1b5"/>

                                <stop offset="65%" stop-color="#d4af55"/>

                                <stop offset="100%" stop-color="#a98035"/>

                            </linearGradient>

                        </defs>

                        <path
                            d="M0 80 C250 80 420 15 600 0 V80Z"
                            fill="#07562e"
                        />

                        <path
                            d="M0 80 C250 80 420 15 600 0"
                            fill="none"
                            stroke="url(#appointmentFormGold)"
                            stroke-width="12"
                        />

                    </svg>

                </div>

            </div>


            <!-- RIGHT SIDE CONTENT -->
            <div class="col-12 col-lg-5">

                <div class="new-appointment-right">


                    <!-- WHY BOOK WITH US -->
                    <div class="new-appointment-why-card">

                        <h3>Why Book With Us?</h3>

                        <div class="new-appointment-gold-divider"></div>


                        <div class="new-appointment-why-list">

                            <!-- Item 01 -->
                            <div class="new-appointment-why-item">

                                <div class="new-appointment-why-icon">
                                    <i class="bi bi-people-fill"></i>
                                </div>

                                <span>
                                    Experienced &amp; Caring Doctors
                                </span>

                            </div>


                            <!-- Item 02 -->
                            <div class="new-appointment-why-item">

                                <div class="new-appointment-why-icon">
                                    <i class="bi bi-lightbulb"></i>
                                </div>

                                <span>Advanced Technology</span>

                            </div>


                            <!-- Item 03 -->
                            <div class="new-appointment-why-item">

                                <div class="new-appointment-why-icon">
                                    <i class="bi bi-cup-hot"></i>
                                </div>

                                <span>
                                    Comfortable &amp; Relaxing Environment
                                </span>

                            </div>


                            <!-- Item 04 -->
                            <div class="new-appointment-why-item">

                                <div class="new-appointment-why-icon">
                                    <i class="bi bi-clock"></i>
                                </div>

                                <span>Convenient Scheduling</span>

                            </div>


                            <!-- Item 05 -->
                            <div class="new-appointment-why-item">

                                <div class="new-appointment-why-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>

                                <span>Personalized Treatment Plans</span>

                            </div>

                        </div>


                        <!-- Tooth Watermark -->
                        <svg
                            class="new-appointment-watermark"
                            viewBox="0 0 100 110"
                            fill="none"
                            aria-hidden="true"
                        >

                            <path
                                d="M50 20
                                   C20 0 0 15 10 45
                                   C15 60 25 65 25 90
                                   C25 110 40 110 44 85
                                   Q50 55 56 85
                                   C60 110 75 110 75 90
                                   C75 65 85 60 90 45
                                   C100 15 80 0 50 20Z"
                                stroke="currentColor"
                                stroke-width="5"
                            />

                        </svg>


                        <!-- Bottom Gold Curve -->
                        <svg
                            class="new-appointment-why-curve"
                            viewBox="0 0 400 75"
                            preserveAspectRatio="none"
                            aria-hidden="true"
                        >

                            <defs>

                                <linearGradient id="appointmentWhyGold">

                                    <stop offset="0%" stop-color="#a98035"/>

                                    <stop offset="45%" stop-color="#fff1b5"/>

                                    <stop offset="100%" stop-color="#d4af55"/>

                                </linearGradient>

                            </defs>

                            <path
                                d="M0 75 Q250 75 400 0"
                                fill="none"
                                stroke="url(#appointmentWhyGold)"
                                stroke-width="14"
                            />

                        </svg>

                    </div>


                    <!-- NEED HELP CARD -->
                    <div class="new-appointment-help-card">

                        <h3>Need Help?</h3>

                        <p class="new-appointment-help-description">
                            Our friendly team is here to assist you.
                        </p>


                        <div class="new-appointment-help-list">

                            <!-- Phone Number -->
                            <div class="new-appointment-help-item">

                                <div class="new-appointment-help-icon">
                                    <i class="bi bi-telephone-fill"></i>
                                </div>

                                <div class="new-appointment-help-text">

                                    <a href="tel:+919290019948">
                                        +91 9290019948
                                    </a>

                                </div>

                            </div>


                            <!-- Email Address -->
                            <div class="new-appointment-help-item">

                                <div class="new-appointment-help-icon">
                                    <i class="bi bi-envelope"></i>
                                </div>

                                <div class="new-appointment-help-text">

                                    <a href="mailto:srinivasadentalkakinada@gmail.com">
                                        srinivasadentalkakinada@gmail.com
                                    </a>

                                </div>

                            </div>


                            <!-- Working Hours -->
                            <div class="new-appointment-help-item">

                                <div class="new-appointment-help-icon">
                                    <i class="bi bi-clock"></i>
                                </div>

                                <div class="new-appointment-help-text">

                                    <strong>
                                        Mon – Sat: 9:00 AM – 8:30 PM
                                    </strong>

                                    <br>

                                    <strong>
                                        Sunday: 9:00 AM – 1:00 PM
                                    </strong>

                                </div>

                            </div>

                        </div>


                        <!-- Decorative Dental Image -->
                        <!-- <img
                            src="assets/img/appointment-help-tooth.png"
                            alt=""
                            class="new-appointment-help-image"
                            loading="lazy"
                        > -->

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>




<script>

document.addEventListener("DOMContentLoaded", function () {

    const section = document.querySelector(
        ".new-appointment-section"
    );

    if (!section) return;

    const dateInput = section.querySelector(
        "#appointmentDate"
    );

    const timeInput = section.querySelector(
        "#appointmentTime"
    );

    if (!dateInput || !timeInput) return;


    // Current date and time in India
    function getClinicNow() {

        const parts = new Intl.DateTimeFormat("en-GB", {

            timeZone: "Asia/Kolkata",
            year: "numeric",
            month: "2-digit",
            day: "2-digit",
            hour: "2-digit",
            minute: "2-digit",
            hourCycle: "h23"

        }).formatToParts(new Date());

        const values = Object.fromEntries(
            parts.map(part => [part.type, part.value])
        );

        return {

            date: `${values.year}-${values.month}-${values.day}`,

            minutes:
                Number(values.hour) * 60 +
                Number(values.minute)

        };

    }


    // Disable previous dates
    dateInput.min = getClinicNow().date;


    // Convert 24-hour time to AM / PM
    function formatTime(hours, minutes) {

        const period = hours >= 12 ? "PM" : "AM";

        const displayHour = hours % 12 || 12;

        return `${displayHour}:${String(minutes).padStart(2, "0")} ${period}`;

    }


    // Generate appointment slots
    function generateTimeSlots() {

        const now = getClinicNow();

        dateInput.min = now.date;

        timeInput.innerHTML = "";

        timeInput.disabled = true;


        const placeholder = new Option(
            "Select Time",
            "",
            true,
            true
        );

        placeholder.disabled = true;

        timeInput.add(placeholder);


        if (
            !dateInput.value ||
            dateInput.value < now.date
        ) {

            placeholder.text = "Select a Valid Date";

            return;

        }


        const selectedDate = new Date(
            dateInput.value + "T00:00:00+05:30"
        );


        // Check Sunday in Indian timezone
        const weekday = new Intl.DateTimeFormat("en-US", {

            timeZone: "Asia/Kolkata",
            weekday: "long"

        }).format(selectedDate);

        const isSunday = weekday === "Sunday";


        // Clinic Opening Time
        const openingTime = 9 * 60;


        // Clinic Closing Time
        const closingTime = isSunday
            ? 13 * 60
            : 20 * 60 + 30;


        // Appointment interval: 30 minutes
        const interval = 30;

        let availableSlots = 0;


        for (
            let time = openingTime;
            time + interval <= closingTime;
            time += interval
        ) {

            // Hide past slots for today's date
            if (
                dateInput.value === now.date &&
                time <= now.minutes
            ) {

                continue;

            }


            const hours = Math.floor(time / 60);

            const minutes = time % 60;


            const value =
                String(hours).padStart(2, "0") +
                ":" +
                String(minutes).padStart(2, "0");


            const option = new Option(
                formatTime(hours, minutes),
                value
            );

            timeInput.add(option);

            availableSlots++;

        }


        if (availableSlots === 0) {

            placeholder.text = "No Time Slots Available";

        } else {

            timeInput.disabled = false;

        }

    }


    dateInput.addEventListener(
        "change",
        generateTimeSlots
    );


    // Prevent submission without a valid time
    const form = section.querySelector(
        ".new-appointment-form"
    );

    if (form) {

        form.addEventListener("submit", function (event) {

            const selectedTime = timeInput.value;

            generateTimeSlots();

            const validSlot = Array.from(
                timeInput.options
            ).some(option =>
                option.value === selectedTime &&
                !option.disabled
            );

            if (!selectedTime || !validSlot) {

                event.preventDefault();

                alert("Please select a valid appointment date and time.");

                return;

            }

            timeInput.value = selectedTime;

        });

    }

    generateTimeSlots();

});

</script>

<?php include 'footer.php'; ?>