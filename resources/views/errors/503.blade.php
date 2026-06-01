@php
    $code = 503;
    $title = 'Service unavailable';
    $message = isset($message) ? $message : 'We are temporarily down for maintenance. Please try again in a few minutes.';
@endphp
@extends('errors.layout')
