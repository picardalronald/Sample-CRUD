<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css']);
    <title>Add user information</title>
</head>

<body>
    <div class="p-6 max-w-xl mx-auto bg-white border border-gray-300 rounded-lg shadow-sm">

        <h2 class="text-xl font-semibold mb-4">Add New Record</h2>



        <form action="{{ route('addinfo.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            <!-- Name -->
            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input type="text"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter full name" value="{{ $user->name }}" name="name">

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <!-- Gender -->
            <div>
                <label class="block text-sm font-medium mb-1">Gender</label>
                <select value="{{ $user->gender }}" name="gender"
                    class="w-full px-3 py-2 border rounded bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="" disabled {{ old('gender', $user->gender ?? '') == '' ? 'selected' : '' }}>
                        Select gender</option>
                    <option value="Male" {{ $user->gender ?? '' == 'Male' ? 'selected' : '' }}>Male
                    </option>
                    <option value="Female"{{ $user->gender ?? '' == 'Female' ? 'selected' : '' }}>Female
                    </option>
                </select>

                @error('gender')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Address -->
            <div>
                <label class="block text-sm font-medium mb-1">Address</label>
                <input class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    rows="3" type="text" placeholder="Enter address" value="{{ $user->address }}"
                    name="address">

                @error('address')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="example@mail.com" value="{{ $user->email }}" name="email">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input type="text"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="09xxxxxxxxx" value="{{ $user->phone }}" name="phone">

                @error('phone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex items-center gap-2 pt-2">

                <a href="{{ route('overview') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Cancel
                </a>

                <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Submit
                </button>
            </div>

        </form>

    </div>
</body>

</html>
