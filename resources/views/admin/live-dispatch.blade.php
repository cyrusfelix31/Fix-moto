@extends('admin.layouts.app')

@section('title', 'Live Dispatch')
@section('page_title', 'Live Dispatch')

@section('content')
    @include('dispatch.monitor', ['mode' => 'admin'])
@endsection