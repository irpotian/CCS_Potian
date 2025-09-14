@extends('layout')

@section('title', 'About Us Page')

@section('content')


    <h1 class="text-success">About Us</h1>
    <p class="lead"> Welcome to the College of Computer Studies (CCS) Website. 
        We are dedicated to providing excellent IT education, research opportunities, 
        and training that prepare students for real-world challenges. </p>

    <a href="/home" class="btn btn-outline-primary m-2">Back to Home Page</a>
    <a href="/contact" class="btn btn-outline-success m-2">Go to Contact Page</a>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("About Page Loaded");
        });
    </script>
@endsection
