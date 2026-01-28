@extends('layouts.master')

@section('title', 'Order Confirmation')

@section('content')
    @livewire('confirmation-component', ['id' => $orderId ?? request()->route('id')])
@endsection