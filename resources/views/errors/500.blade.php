@php
    $code = 500;
    $title = 'Server error';
    $message = config('app.debug') && isset($exception) && $exception->getMessage()
        ? $exception->getMessage()
        : 'Something went wrong on our end. Please try again later or contact support.';
@endphp
@extends('errors.layout')
