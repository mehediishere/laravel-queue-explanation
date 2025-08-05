@extends('layouts.master')

@section('content')
    <div class="flex justify-center mt-10">
        <div class="w-full max-w-md bg-white shadow-md rounded px-8 pt-6 pb-8">
            <h2 class="text-2xl text-violet-500 font-bold mb-6 text-center">Register</h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 px-4 py-2 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-violet-700 leading-tight focus:outline-none focus:shadow-outline"
                           required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="shadow appearance-none border rounded w-full py-2 px-3 text-violet-700 leading-tight focus:outline-none focus:shadow-outline"
                           required>
                </div>

                <div class="flex items-center justify-center">
                    <button type="submit"
                            class="bg-violet-500 hover:bg-violet-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
