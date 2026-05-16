@extends('client.layouts.head')


@section('main-content')
    <div class="container-lg">

        <div class="row justify-content-center my-4">
            <div class="col-7">
                <div>
                    <img src="{{ asset('img/nature3.jpg') }}" class="w-100" alt="">
                </div>

                <div class="h1 mt-2">
                    {{ $place->id }}
                    {{ $place->name }}
                </div>

                <div class="d-flex justify-content-between">
                    <div>
                        <i class="bi bi-calendar"></i>
                        {{ ($place->created_at)->format('d.m.Y') }}
                    </div>
                </div>

                <div class="my-4 h3">
                   Category: {{ $place->category->name }}
                </div>
            </div>
        </div>
    </div>
@endsection