@php
    $code = isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 400;
    $heading = 'درخواست مکمل نہ ہو سکی';
    $message = 'آپ کی درخواست پر عمل نہیں ہو سکا۔ براہِ کرم دوبارہ کوشش کریں یا صفحہ اول پر واپس جائیں۔';
@endphp
@extends('errors.layout')
