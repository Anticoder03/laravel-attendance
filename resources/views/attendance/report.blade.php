<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10 p-6 rounded shadow bg-white dark:bg-gray-800">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Attendance Report</h2>

        <form action="{{ route('attendance.report') }}" method="GET" class="mb-4 flex items-center space-x-2">
            <label class="font-semibold text-gray-700 dark:text-gray-300">Select Date:</label>
            <input 
                type="date" 
                name="date" 
                value="{{ $date }}" 
                class="border px-3 py-2 rounded bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600">
            <button 
                type="submit" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition dark:bg-blue-500 dark:hover:bg-blue-600">
                Filter
            </button>
        </form>

        <table class="w-full border mt-4 border-gray-300 dark:border-gray-600">
            <thead>
                <tr class="bg-gray-200 dark:bg-gray-700">
                    <th class="p-2 text-gray-700 dark:text-gray-300">Student Name</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Roll Number</th>
                    <th class="p-2 text-gray-700 dark:text-gray-300">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr class="border-b border-gray-300 dark:border-gray-600">
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->name }}</td>
                        <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->roll_number }}</td>
                        <td class="p-2 text-center">
                            @if($student->attendances->first())
                                @if($student->attendances->first()->status)
                                    <span class="text-green-600 dark:text-green-400 font-semibold">Present</span>
                                @else
                                    <span class="text-red-600 dark:text-red-400 font-semibold">Absent</span>
                                @endif
                            @else
                                <span class="text-gray-500 dark:text-gray-400">Not Marked</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
