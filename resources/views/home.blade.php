<x-app-layout>

<header>
    <div class="position-relative">
        <div class="container-fluid"></div>
        <div class="overlay1"></div>
    </div>
</header>

<main>
    <section class="welcome">
        <div class="container mt-5">
            <div class="bg-dark text-white text-center py-5">
                <h1>Welcome to CO-WORK</h1>

                <div class="col-6 mx-auto my-5">
                    <h2 class="border border-1 border-white text-center p-5 rounded-5">Book a space to work today!</h2>
                </div>

                <a class="caption2 border border-1 border-white text-center p-3 rounded-pill" href="#booking-content">Explore the space
                    <span><i class="bi bi-arrow-right"></i></span>
                </a>
                
            </div>
        </div>
    </section>

    <section>
        <div class="container mt-5">
            <h3>Amenities</h3>

            <div class="row mt-5 row-gap-5">
                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-wifi"></i>
                    </div>
                    <h5>High-speed Wi-Fi and wired internet</h5>
                </div>
                
                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-coffee"></i>
                    </div>
                    <h5>Pantry access</h5>
                </div>

                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <h5>24/7 access</h5>
                </div>
                
                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-volume-control-phone"></i>
                    </div>
                    <h5>Private phone booths</h5>
                </div>

                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-print"></i>
                    </div>
                    <h5>Printing and scanning</h5>
                </div>

                <div class="col-6 col-md-4 text-center">
                    <div class="border border-3 rounded-5 p-2 mb-2">
                        <i class="fa fa-paw"></i>
                    </div>
                    <h5>Pet-friendly</h5>
                </div>
            </div>
        </div>
    </section>

    <section class="content" id="booking-content">
        <div class="container mt-5">
            <div class="row row-gap-5 justify-content-around my-5">
                <!-- Day Pass -->
                <div class="col-md-6">
                    <div class="card text-center border-2 border-dark rounded-3">
                        <img src="{{ asset('images/daypass.jpg') }}" class="img-fluid card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Day Pass</h5>
                            <p class="card-text">Need a space to work for the day? <br> MYR 50 gets you a desk and access to all of our amenities. Come hang out!</p>
                            <a href="bookings_day_pass" class="btn btn-primary">Book now!</a>
                        </div>
                    </div>
                </div>

                <!-- Meeting Room -->
                <div class="col-md-6">
                    <div class="card text-center border-2 border-dark rounded-3">
                        <img src="{{ asset('images/meetingroom.jpg') }}" class="img-fluid card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Meeting Room</h5>
                            <p class="card-text">Need a space to host your meetings? Whether it's a small discussion room or a boardroom, we've got you covered!</p>
                            <a href="bookings_meeting_rooms" class="btn btn-primary">Book now!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

</x-app-layout>