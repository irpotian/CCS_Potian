@extends('layout')

@section('title', 'Home Page')

@section('content')

    <h1 class ="text-primary">Welcome to the College of Computer Studies (CCS) Department</h1>
    <p class="lead ">This is the Home Page of our CCS Website.</p>

     <a href="/about" class="btn btn-outline-primary m-2">Go to About Page</a>
      <a href="/contact" class="btn btn-outline-primary m-2">Go to Contact Page</a>
   @endsection

   @section('scripts')
   <script>
    document.addEventListener("DOMContentLoaded", () => {
        console.log("Home Page Loaded");
    });
   </script>
   @endsection
