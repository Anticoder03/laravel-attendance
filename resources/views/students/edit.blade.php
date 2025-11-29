<x-app-layout>
    <div class="max-w-lg mx-auto mt-10 p-6 rounded shadow bg-white dark:bg-gray-800">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">Edit Student</h2>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold dark:text-gray-300">Name</label>
                <input 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $student->name) }}" 
                    class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600" 
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold dark:text-gray-300">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    value="{{ old('email', $student->email) }}" 
                    class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold dark:text-gray-300">Roll Number</label>
                <input 
                    type="text" 
                    name="roll_number" 
                    value="{{ old('roll_number', $student->roll_number) }}" 
                    class="w-full border rounded px-3 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-600" 
                    required>
            </div>

            <button 
                type="submit" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition dark:bg-blue-500 dark:hover:bg-blue-600">
                Update Student
            </button>
        </form>
    </div>
</x-app-layout>
