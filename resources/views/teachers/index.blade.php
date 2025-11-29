<x-app-layout>
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Teachers</h2>

    <a href="{{ route('teachers.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition mb-4 inline-block">Add Teacher</a>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">Name</th>
                <th class="p-2">Email</th>
                <th class="p-2">Employee ID</th>
                <th class="p-2">Subject</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
                <tr class="border-b">
                    <td class="p-2">{{ $teacher->name }}</td>
                    <td class="p-2">{{ $teacher->email }}</td>
                    <td class="p-2">{{ $teacher->employee_id }}</td>
                    <td class="p-2">{{ $teacher->subject }}</td>
                    <td class="p-2 flex space-x-2">
                        <a href="{{ route('teachers.edit', $teacher) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('teachers.destroy', $teacher) }}" method="POST" onsubmit="return confirm('Delete this teacher?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
