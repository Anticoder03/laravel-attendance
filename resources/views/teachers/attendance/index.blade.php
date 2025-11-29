<x-app-layout>
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white dark:bg-gray-800 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Mark Attendance</h2>

    <form action="{{ route('teachers.attendance.mark') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="font-semibold text-gray-700 dark:text-gray-300">Select Date:</label>
            <input type="date" name="date" value="{{ date('Y-m-d') }}" class="border px-3 py-2 rounded">
        </div>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-700">
                    <th class="p-2">Student Name</th>
                    <th class="p-2 text-center">Present</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                <tr class="border-b">
                    <td class="p-2">{{ $student->name }}</td>
                    <td class="p-2 text-center">
                        <input type="checkbox" name="status[{{ $student->id }}]" value="1">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">Submit</button>
    </form>
</div>
</x-app-layout>
