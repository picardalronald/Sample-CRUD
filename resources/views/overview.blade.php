<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css'])
    <title>Document</title>
</head>

<body>

    <div class="flex flex-col justify-center p-6">

        <!-- Add Button -->
        <div class="mb-4">
            <a href="{{ route('addinfo') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                + Add New
            </a>
        </div>
    
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded-lg">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">Name</th>
                        <th class="px-4 py-3 text-left">Gender</th>
                        <th class="px-4 py-3 text-left">address</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Phone</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
    
                <tbody>
                    @foreach ($alluser as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->gender }}</td>
                        <td class="px-4 py-3">{{ $user->address }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->phone }}</td>
                        <td class="px-4 py-3 flex justify-center">
                          <div class="flex items-center gap-1">
                            <a href="{{ route('addinfo.edit', $user->id) }}"  class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
                                Edit
                            </a>
                          <form action="{{ route('addinfo.delete', $user->id) }}" method="POST">
                            @csrf
                            <button class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Delete
                            </button>
                          </form>
                          </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    
    </div>
    
</body>

</html>
