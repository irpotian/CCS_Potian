@extends('layout')

@section('title', 'Contact Page')

@section('content')

    <h1 class="text-primary">Contact Us</h1>
    <form action="" method="POST" class="bg-white p-4 shadow rounded mx-auto" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label fw-bold">Full Name:</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email Address:</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email (e.g., student@my.cspc.edu.ph)" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Message:</label>
            <textarea name="message" rows="4" class="form-control" placeholder="Write your message or inquiry here..." required></textarea>
        </div>

        <button type="submit" class="btn btn-success w-100">Send Message</button>
    </form>

       <div class="mt-3">
        <a href="/home" class="btn btn-outline-primary m-2">Back to Home</a>
        <a href="/about" class="btn btn-outline-success m-2">Go to About Page</a>
    </div>
    @endsection


@section('scripts')
     <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Contact Page Loaded");

            const form = document.querySelector("form");
            form.addEventListener("submit", function(e) {
                e.preventDefault();
                alert("Form submitted successfully!");
            });
        });
    </script>

@endsection
