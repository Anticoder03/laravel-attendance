<x-app-layout>
    @if(session('success'))
    <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4 text-gray-600 dark:text-gray-200">Students</h2>

        <a href="{{ route('students.create') }}" 
           class="inline-block bg-green-600 text-white px-4 py-2 rounded mb-4 hover:bg-green-700 dark:bg-green-500 dark:hover:bg-green-600 transition">
            + Add Student
        </a>

        <table class="w-full mt-4 border border-gray-300 dark:border-gray-600">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-700">
                    <th class="p-2 text-gray-700 dark:text-gray-300">ID</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Name</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Roll No</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr class="border-b border-gray-300 dark:border-gray-600">
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->id }}</td>
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->name }}</td>
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->roll_number }}</td>
                        <td class="p-2 flex gap-2">
                            <a href="{{ route('students.edit', $student) }}" class="text-blue-500">Edit</a>

                            <form action="{{ route('students.destroy', $student) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
