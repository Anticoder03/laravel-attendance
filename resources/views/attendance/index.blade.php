<x-app-layout>
    <div class="max-w-3xl mx-auto mt-10 p-6 rounded shadow bg-white dark:bg-gray-800">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Mark Attendance</h2>

        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4 dark:bg-green-700 dark:text-green-100">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('attendance.mark') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold text-gray-700 dark:text-gray-300">Date</label>
                <input 
                    type="date" 
                    name="date" 
                    class="border px-3 py-2 rounded w-full bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600" 
                    required>
            </div>

            <table class="w-full border mt-4 border-gray-300 dark:border-gray-600">
                <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="p-2 text-gray-700 dark:text-gray-300">Student</th>
                        <th class="p-2 text-gray-700 dark:text-gray-300">Present</th>
                        <th class="p-2 text-gray-700 dark:text-gray-300">Absent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr class="border-b border-gray-300 dark:border-gray-600">
                            <td class="p-2 text-gray-800 dark:text-gray-100">{{ $student->name }}</td>
                            <td class="p-2 text-center">
                                <input type="radio" name="status[{{ $student->id }}]" value="1" checked>
                            </td>
                            <td class="p-2 text-center">
                                <input type="radio" name="status[{{ $student->id }}]" value="0">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button 
                type="submit" 
                class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition dark:bg-blue-500 dark:hover:bg-blue-600">
                Submit Attendance
            </button>
        </form>
    </div>
</x-app-layout>
