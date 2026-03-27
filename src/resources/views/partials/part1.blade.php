@extends("main")
<style>div { color:pink}</style>
<script>console.log("heree")</script>
@section("core")
This is part1
@endsection


@push("scripts")
<script>console.log("1")</script>
@endpush

@push("scripts")
<script>console.log("12")</script>

@endpush

@push("scripts")
<script>console.log("13")</script>

@endpush


<div>MY DIV</div>

<x-my_component></x-my_component>

@use()