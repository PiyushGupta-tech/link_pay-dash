<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @php $appName = setting('app_name') ?? config('app.name'); @endphp
    <meta name="description" content="{{ $appName }} - Your Modern Payment Gateway">
    <meta name="keywords" content="payment gateway, merchant panel, online payments, digital payments">

    <title>{{ $appName }} - Login</title>

    <link rel="icon" type="image/png" href="{{ url('assets-home/images/logo/linkpay-logo-green.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary-razorpay-blue: #16A34A; /* LinkPay green - matches logo */
            --light-blue-bg: #F0FDF4; /* Light green for background */
            --text-color-dark: #2F363F; /* Dark text for headings */
            --text-color-medium: #4A5568; /* Medium text for body */
            --text-color-light: #718096; /* Lighter text for small info */
            --border-color-light: #E2E8F0; /* Light border for inputs */
            --bg-neutral-light: #F7FAFC; /* Neutral light background for secondary areas */
            --shadow-subtle: 0 4px 12px rgba(0, 0, 0, 0.08); /* Softer shadow */
            --border-radius-lg: 0.75rem; /* Larger border-radius */
            --font-inter: 'Inter', sans-serif;
        }

        body {
            font-family: var(--font-inter);
            background-color: var(--bg-neutral-light); /* Or a specific image */
            display: flex;
            justify-content: flex-end;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem; /* Slightly reduced padding */
            color: var(--text-color-dark);
            overflow: hidden; /* Prevent scrollbar from background image */
        }

        /* Full-screen background - gradient fallback */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1e3a5f 100%);
            background-size: cover;
            background-position: center;
            z-index: -1;
        }


        .auth-container {
            background-color: white; /* Only the right form side will be white */
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-subtle);
            max-width: 900px; /* Adjusted max width */
            /*width: 100%;*/
            display: flex;
            overflow: hidden;
            min-height: 550px; /* Ensure sufficient height */
        }

        .auth-image-side {
            flex: 1;
            min-width: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 2.5rem;
            position: relative;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1a365d 100%);
            /* Background image: replace with local path e.g. url('/assets-home/images/auth-bg.jpg') */
            background-image: url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1200&q=85'), linear-gradient(135deg, #1e3a5f 0%, #2d5a87 50%, #1a365d 100%);
            background-size: cover, cover;
            background-position: center, center;
            background-repeat: no-repeat, no-repeat;
            color: white;
            text-align: left;
            flex-direction: column;
            overflow: hidden;
        }
        .auth-image-side::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            z-index: 0;
        }
        .auth-image-side::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(160deg, rgba(30, 58, 95, 0.78) 0%, rgba(26, 54, 93, 0.72) 50%, rgba(45, 90, 135, 0.68) 100%);
            z-index: 0;
        }
        .auth-image-side .auth-hero-visual {
            position: absolute;
            right: 4%;
            bottom: 6%;
            width: 38%;
            max-width: 260px;
            z-index: 1;
            opacity: 0.97;
        }
        .auth-image-side .auth-hero-visual img,
        .auth-image-side .auth-hero-visual .hero-dashboard-svg {
            width: 100%;
            height: auto;
            display: block;
        }
        .auth-image-side .auth-hero-visual .hero-dashboard-svg {
            border-radius: 14px;
            filter: drop-shadow(0 25px 50px -12px rgba(0, 0, 0, 0.4));
        }
        .auth-image-side .auth-image-content {
            position: relative;
            z-index: 2;
        }

        .auth-image-side .auth-image-content {
            z-index: 2;
            padding: 0 2rem; /* Inner padding */
            max-width: 380px; /* Control width of content */
            margin-right: auto; /* Keep text left; hero visual stays right */
        }

        .auth-image-side .auth-image-content img {
            max-width: 250px; /* Larger logo on left side */
            margin-bottom: 2.5rem;
            filter: brightness(0) invert(1); /* Keep white for dark background */
        }
        .auth-image-side .auth-image-content h2 {
            font-size: 2.5rem; /* Larger heading */
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .auth-image-side .auth-image-content .feature-list {
            list-style: none;
            padding: 0;
            margin-top: 2rem;
        }

        .auth-image-side .auth-image-content .feature-list li {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        .auth-image-side .auth-image-content .feature-list li::before {
            content: '✓'; /* Checkmark icon */
            color: #4CAF50; /* Green checkmark */
            font-size: 1.3rem;
            margin-right: 0.75rem;
            font-weight: 700;
        }


        .auth-form-side {
            flex: 1;
            background-color: white; /* Explicitly white background for the form side */
            padding: 2.5rem; /* Padding inside the card */
            display: flex;
            flex-direction: column;
            justify-content: center; /* Center content vertically */
            position: relative;
            max-width: 450px; /* Fixed width for the form side */
            box-shadow: var(--shadow-subtle); /* A distinct shadow for the form card itself */
        }

        .auth-form-side .form-header-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .auth-form-side .form-header-logo img {
            max-width: 220px;
            max-height: 100px;
            width: auto;
            height: auto;
            object-fit: contain;
            background: transparent;
        }
        .auth-form-side .form-header-logo img.linkpay-logo-img {
            max-width: 220px;
            max-height: 100px;
        }
        .auth-form-side .form-header-logo + h5 { /* Adjust heading right after logo */
            margin-top: 1rem;
        }

        h5.auth-heading {
            font-size: 1.6rem; /* Form heading size */
            font-weight: 600;
            color: var(--text-color-dark);
            margin-bottom: 0.75rem; /* Closer to the form elements */
            text-align: center;
        }
        .auth-form-side p.auth-subheading {
            font-size: 0.95rem;
            color: var(--text-color-medium);
            margin-bottom: 2rem;
            text-align: center;
            line-height: 1.4;
        }

        .form-group label {
            display: none; /* Hide labels as per Razorpay design */
        }
        .form-control {
            border-radius: 0.4rem; /* Slightly smaller border-radius for inputs */
            padding: 0.9rem 1rem; /* More padding */
            border: 1px solid var(--border-color-light);
            font-size: 0.95rem;
            color: var(--text-color-dark);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control:focus {
            border-color: var(--primary-razorpay-blue);
            box-shadow: 0 0 0 0.2rem rgba(51, 97, 233, 0.25); /* Focus shadow for primary blue */
        }
        .form-control::placeholder {
            color: #A0AEC0; /* Lighter placeholder */
            opacity: 1;
        }

        .btn-primary {
            background-color: var(--primary-razorpay-blue);
            border-color: var(--primary-razorpay-blue);
            border-radius: 0.4rem;
            padding: 0.9rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            width: 100%;
            margin-top: 1.5rem;
            box-shadow: 0 2px 6px rgba(51, 97, 233, 0.2);
        }
        .btn-primary:hover {
            background-color: #2a52d3; /* Darker blue on hover */
            border-color: #2a52d3;
            box-shadow: 0 4px 10px rgba(51, 97, 233, 0.3);
        }
        .btn-primary:active {
            box-shadow: none;
        }

        .separator {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 2rem 0; /* Space around the separator */
            color: var(--text-color-light);
        }
        .separator::before,
        .separator::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border-color-light);
        }
        .separator:not(:empty)::before {
            margin-right: .75em;
        }
        .separator:not(:empty)::after {
            margin-left: .75em;
        }

        .btn-google {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0.85rem 1.5rem;
            border: 1px solid var(--border-color-light);
            border-radius: 0.4rem;
            background-color: white;
            color: var(--text-color-medium);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-google .material-symbols-outlined {
            margin-right: 0.75rem;
            font-size: 1.25rem;
            color: #EA4335; /* Google red */
        }
        .btn-google:hover {
            background-color: var(--bg-neutral-light);
            border-color: #D1D9E0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .form-footer-legal-text {
            font-size: 0.75rem;
            color: var(--text-color-light);
            text-align: center;
            margin-top: 2.5rem; /* Space below button */
            line-height: 1.4;
        }
        .form-footer-legal-text a {
            color: var(--primary-razorpay-blue);
            text-decoration: none;
            font-weight: 500;
        }
        .form-footer-legal-text a:hover {
            text-decoration: underline;
        }

        /* Error messages */
        .text-danger {
            color: #ef4444 !important; /* A slightly softer red for errors */
            font-size: 0.85rem;
            margin-top: 0.5rem;
            display: block;
            text-align: left; /* Ensure error messages align with input */
        }
        .form-check-label {
            color: var(--text-color-secondary);
            font-size: 0.9rem;
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) { /* Medium devices and smaller */
            body::before {
                display: none; /* Hide full background image on small screens */
            }
            body {
                background-color: var(--bg-neutral-light); /* Fallback background for small screens */
            }

            .auth-container {
                flex-direction: column; /* Stack image and form vertically */
                max-width: 400px; /* Narrower card on small screens */
                min-height: auto; /* Auto height */
                box-shadow: var(--shadow-subtle);
            }
            .auth-image-side {
                display: none; /* Hide image side completely on small screens */
            }
            .auth-form-side {
                width: 100%; /* Full width of its container */
                max-width: 100%; /* Ensure it doesn't break */
                padding: 2rem; /* Adjusted padding */
                box-shadow: none; /* No extra shadow for inner form card */
            }
            .auth-form-side .form-header-logo {
                margin-bottom: 1.25rem;
            }
            h5.auth-heading {
                font-size: 1.4rem;
                margin-bottom: 0.5rem;
            }
            p.auth-subheading {
                margin-bottom: 1.5rem;
            }
            .separator {
                margin: 1.5rem 0;
            }
            .form-footer-legal-text {
                margin-top: 2rem;
            }
            .mb-3 { /* General margin-bottom for form groups */
                margin-bottom: 1rem !important;
            }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-container {
            animation: fadeInUp 0.6s ease-out;
        }
        .auth-form-side {
            animation: fadeInUp 0.5s ease-out 0.15s both;
        }
        .btn-primary {
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        .form-control:focus {
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
    </style>
    @yield('css')
</head>

<body>
    <div class="auth-container">
        <div class="auth-image-side">
            <div class="auth-image-content">
                <h2>{{ $appName }}</h2>
                <p style="font-size: 1.1rem; margin-top: 0.5rem; opacity: 0.95;">Secure payments, simplified.</p>
                <ul class="feature-list">
                    <li>Fast &amp; secure transactions</li>
                    <li>Easy dashboard &amp; reports</li>
                    <li>24/7 support</li>
                </ul>
            </div>
        </div>
        <div class="auth-form-side">
            <div class="form-header-logo">
                <img src="{{ asset('assets-home/images/logo/linkpay-logo-green.png') }}" alt="{{ $appName }}" class="linkpay-logo-img">
            </div>
            <h5 class="auth-heading">Welcome to {{ $appName }}</h5>
            <p class="auth-subheading">Get started with your email or phone number</p>
            @yield('content')
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"
        integrity="sha512-STof4xm1wgkfm7heWqFJVn58Hm3EtS31XFaagaa8VMReCXAkQnJZ+jEy8PCC/iT18dFy95WcExNHFTqLyp72eQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"
        integrity="sha512-rstIgDs0xPgmG6RX1Aba4KV5cWJbAMcvRCVmglpam9SoHZiUCyQVDdH2LPlxoHtrv17XWblE/V/PP+Tr04hbtA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="/admin_assets/js/main.js"></script>
    <script src="/admin_assets/js/sweet-alert.js"></script>

    @yield('js')
</body>

</html>