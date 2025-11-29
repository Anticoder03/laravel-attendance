<x-app-layout>
<div class="max-w-4xl mx-auto mt-10 p-6 bg-white dark:bg-gray-800 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Attendance Report</h2>

    <form action="{{ route('teachers.attendance.report') }}" method="GET" class="mb-4 flex items-center space-x-2">
        <label class="font-semibold text-gray-700 dark:text-gray-300">Select Date:</label>
        <input type="date" name="date" value="{{ $date }}" class="border px-3 py-2 rounded">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Filter</button>
    </form>

    <table class="w-full border mt-4">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2">Student Name</th>
                <th class="p-2">Roll Number</th>
                <th class="p-2 text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
                <tr class="border-b">
                    <td class="p-2">{{ $student->name }}</td>
                    <td class="p-2">{{ $student->roll_number }}</td>
                    <td class="p-2 text-center">
                        @if($student->attendances->first())
                            @if($student->attendances->first()->status)
                                <span class="text-green-600 font-semibold">Present</span>
                            @else
                                <span class="text-red-600 font-semibold">Absent</span>
                            @endif
                        @else
                            <span class="text-gray-500">Not Marked</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
