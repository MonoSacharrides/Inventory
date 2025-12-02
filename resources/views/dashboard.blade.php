@extends('layouts.master')
@section('title', 'Dashboard')

@section('content')
<div class="col-lg-12 mb-5">
    <div class="single_element">
        <div class="quick_activity">
            <div class="row">
                <div class="col-12">
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Oops!</strong> {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                    @if(\Auth::user()->status == 'active')
                        @if(\Auth::user()->user_type == 'admin')
                            <div class="quick_activity_wrap">
                                <div class="single_quick_activity">
                                    <h4>Total Collectible</h4>
                                    <h3>₱ <span class="counter">{{ number_format($total_collectible, 2) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Total Collection</h4>
                                    <h3>₱ <span class="counter">{{ number_format($total_collection, 2) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Total Monthly Collectible</h4>
                                    <h3>₱ <span class="counter">{{ number_format($total_monthly_collectible, 2) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Total Monthly Collection</h4>
                                    <h3>₱ <span class="counter">{{ number_format($total_monthly_collection, 2) }}</span> </h3>
                                </div>
                            </div>
                        @endif

                        <div class="quick_activity_wrap">
                            @if(\Auth::user()->user_type == 'technician')
                                <div class="single_quick_activity">
                                    <h4>Active Tickets</h4>
                                    <h3>👤 <span class="counter">{{ number_format($clients) }}</span> </h3>
                                </div>
                            @endif
                            @if(\Auth::user()->user_type == 'admin')
                                <div class="single_quick_activity">
                                    <h4>Active Clients</h4>
                                    <h3>👤 <span class="counter">{{ number_format($clients) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Active Subscriptions</h4>
                                    <h3>🎫 <span class="counter">{{ number_format($subscriptions) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Total Cash In</h4>
                                    <h3>₱ <span class="counter">{{ number_format($cash_in, 2) }}</span> </h3>
                                </div>
                                <div class="single_quick_activity">
                                    <h4>Total Cash Out</h4>
                                    <h3>₱ <span class="counter">{{ number_format($cash_out, 2) }}</span> </h3>
                                </div>
                        @endif
                        </div>
                    @endif
                    
                    @if(\Auth::user()->user_type == 'technician' && \Auth::user()->status != 'active')
                        <div class="QA_section border border-dark rounded p-4">
                            <div class="white_box_tittle list_header text-center">
                                <h4>Time In Form</h4>
                            </div>
                            
                            <div class="form-row justify-content-center">
                                <div class="form-group col-6 d-flex justify-content-center">

                                    <div class="border border-dark rounded d-flex justify-content-center col-lg-6 col-12">

                                        <!-- Default Image -->
                                        <img id="photoPreview" 
                                            src="{{ asset('img/user.svg') }}" 
                                            alt="User Photo" 
                                            class="w-100 ">

                                        <!-- Hidden video stream (will show when taking picture) -->
                                        <video id="cameraStream" 
                                            class="w-75 border border-dark rounded" 
                                            style="display:none;" 
                                            autoplay></video>
                                    </div>
                                </div>
                            </div>

                            <!-- Hidden canvas (used for capturing the image) -->
                            <canvas id="snapshotCanvas" width="200" height="250" style="display:none;"></canvas>

                            <div class="form-row text-center justify-content-center">
                                <div class="form-group col-6">
                                    <div>Name: </div>
                                    <div>{{\Auth::user()->name}}</div>
                                </div>
                            </div>
                            <div class="form-row text-center justify-content-center">
                                <div class="form-group col-6">
                                    <div>Date and Time: </div>
                                    <div id='time'></div>
                                </div>
                            </div>
                            <div class="form-row text-center justify-content-center">
                                <div class="form-group col-6">
                                    <div>Location: </div>
                                    <div id='location'></div>
                                </div>
                            </div>
                            <!-- Buttons -->
                            <div class="text-center mt-3">
                                <button id="startCameraBtn" class="btn btn-primary">Take Picture</button>
                                <button id="captureBtn" class="btn btn-success" style="display:none;">Capture</button>
                            </div>
                            <div class="form-row justify-content-center">
                                <button id="submitBtn" class="btn btn-primary mt-3" style="display:none;">Time In</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>

    @if(\Auth::user()->user_type == 'technician' && \Auth::user()->status != 'active')
    
        const startBtn = document.getElementById('startCameraBtn');
        const captureBtn = document.getElementById('captureBtn');
        const submitBtn = document.getElementById('submitBtn');

        const photoPreview = document.getElementById('photoPreview'); 
        const cameraStream = document.getElementById('cameraStream'); 
        const snapshotCanvas = document.getElementById('snapshotCanvas');

        let stream;
        var latitude    = null;
        var longitude   = null;
        var timestamp;

        //coordinates guiwanon office
        const referenceLat = 9.9396063;
        const referenceLon = 123.9513173;

        function updateDateTime() {
            const now = new Date();
            const timestamp = now.getTime();

            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit',
                second: '2-digit', // optional (remove if you don't want seconds)
                hour12: true
            };

            document.getElementById('time').innerText = now.toLocaleString('en-US', options);
        }

        function getLocation() {
            if (!navigator.geolocation) {
                document.getElementById('location').innerText = "Geolocation not supported.";
                return;
            }

            navigator.geolocation.getCurrentPosition(success, error);

            function success(position) {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                latitude  = lat;
                longitude = lon;
                

                const url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`;

                fetch(url)
                    .then(res => res.json())
                    .then(data => {
                        const addr = data.address;

                        // Try different fields that may contain the barangay name
                        const barangay =
                            addr.suburb ||
                            addr.neighbourhood ||
                            addr.hamlet ||
                            addr.quarter ||
                            addr.city_district ||
                            "";

                        const city =
                            addr.city ||
                            addr.town ||
                            addr.municipality ||
                            addr.village ||
                            "";

                        const province = addr.state || "";
                        const country = addr.country || "";

                        let locationText = "";

                        if (barangay) locationText += `Barangay ${barangay}, `;
                        if (city) locationText += `${city}, `;
                        if (province) locationText += `${province}, `;
                        if (country) locationText += `${country}`;

                        document.getElementById('location').innerText = locationText;
                    })
                    .catch(() => {
                        document.getElementById('location').innerText = "Unable to retrieve location.";
                    });
            }

            function error() {
                document.getElementById('location').innerText = "Location permission denied.";
            }
        }

        window.onload = () => {
            getLocation();
            setInterval(updateDateTime, 1000);
            // updateDateTime();
        };

        // Start Camera
        startBtn.addEventListener('click', async () => {
            
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true });

                // Hide default image / show camera
                photoPreview.style.display = "none";
                cameraStream.style.display = "block";

                cameraStream.srcObject = stream;

                // Show capture button
                captureBtn.style.display = "inline-block";

            } catch (error) {
                alert("Camera access denied or unavailable.");
                console.error(error);
            }
        });

        // Capture Image
        captureBtn.addEventListener('click', () => {
            const ctx = snapshotCanvas.getContext('2d');

            // Draw video frame into canvas
            ctx.drawImage(cameraStream, 0, 0, snapshotCanvas.width, snapshotCanvas.height);

            // Convert canvas to image
            const photoData = snapshotCanvas.toDataURL("image/png");

            // Show the captured image in the original <img>
            photoPreview.src = photoData;

            // Hide camera, show image again
            cameraStream.style.display = "none";
            photoPreview.style.display = "block";

            // Stop the camera
            stream.getTracks().forEach(track => track.stop());

            // Hide capture button
            captureBtn.style.display = "none";
            submitBtn.style.display = "block";
        });

        submitBtn.addEventListener('click', async () => {
            if (!photoPreview.src || photoPreview.src.includes('user.svg')) {
                alert("Please capture a photo first!");
                return;
            }

            const now = new Date();
            const mysqlTimestamp = now.getFullYear() + "-" +
                String(now.getMonth() + 1).padStart(2, '0') + "-" +
                String(now.getDate()).padStart(2, '0') + " " +
                String(now.getHours()).padStart(2, '0') + ":" +
                String(now.getMinutes()).padStart(2, '0') + ":" +
                String(now.getSeconds()).padStart(2, '0');

            const locationString = `${latitude},${longitude}`;

            const distance = calculateDistance(latitude, longitude, referenceLat, referenceLon);

            // Change radius to 30 meters
            // if (distance > 30) {
            //     alert("You must be within 30 meters of the designated location to check in.");
            //     return; // Prevent the form submission
            // }

            if(!latitude && !longitude) {
                alert("Waiting for location... Please enable GPS.");
                return; 
            }
            
            const formData = new FormData();
            formData.append('time', mysqlTimestamp);
            formData.append('picture', photoPreview.src);
            formData.append('location', locationString);
            formData.append('distance', distance);

            const userId = '{{ \Auth::user()->id }}'; 

            try {
                const response = await fetch(`/time_in/${userId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // include CSRF token for Laravel
                    },
                    body: formData
                });

                if (response.ok) {
                    alert("Time In successful!");
                    window.location.href = '/'; // redirect after success
                } else {
                    const errorData = await response.json();
                    console.error(errorData);
                    alert("Failed to submit Time In.");
                }
            } catch (error) {
                console.error(error);
                alert("An error occurred while submitting Time In.");
            }
        });

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Earth's radius in meters
            const φ1 = lat1 * Math.PI / 180;
            const φ2 = lat2 * Math.PI / 180;
            const Δφ = (lat2 - lat1) * Math.PI / 180;
            const Δλ = (lon2 - lon1) * Math.PI / 180;

            const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                    Math.cos(φ1) * Math.cos(φ2) *
                    Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

            return R * c; // Distance in meters
        }

    @endif
</script>
@endsection