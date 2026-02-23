<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UCC Reserve Booking System</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Navbar -->
  <nav class="bg-blue-700 text-white px-6 py-4 flex justify-between items-center">
    <h1 class="text-xl font-bold">UCC Reserve</h1>
    <div class="space-x-4">
      <a href="#" class="hover:underline">Dashboard</a>
      <a href="#" class="hover:underline">Resources</a>
      <a href="#" class="hover:underline">Bookings</a>
      <a href="#" class="hover:underline">Logout</a>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="p-6">

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-600">Total Resources</h2>
        <p class="text-3xl font-bold text-blue-700">12</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-600">Active Bookings</h2>
        <p class="text-3xl font-bold text-green-600">5</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-gray-600">Pending Requests</h2>
        <p class="text-3xl font-bold text-yellow-500">3</p>
      </div>
    </div>

    <!-- Resource List -->
    <section class="bg-white rounded-xl shadow p-6 mb-8">
      <h2 class="text-xl font-semibold mb-4">Available Resources</h2>
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200 text-left">
            <th class="p-3">Resource Name</th>
            <th class="p-3">Type</th>
            <th class="p-3">Status</th>
            <th class="p-3">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-3">Computer Lab 1</td>
            <td class="p-3">Laboratory</td>
            <td class="p-3 text-green-600 font-medium">Available</td>
            <td class="p-3">
              <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Book</button>
            </td>
          </tr>
          <tr class="border-b">
            <td class="p-3">Projector A</td>
            <td class="p-3">Equipment</td>
            <td class="p-3 text-red-600 font-medium">Reserved</td>
            <td class="p-3">
              <button disabled class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed">Unavailable</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>

        <!-- Booking Management -->
    <section class="bg-white rounded-xl shadow p-6 mb-8">
      <h2 class="text-xl font-semibold mb-4">Bookings</h2>

      <!-- New Booking Form -->
      <form class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <select class="border rounded p-2">
          <option selected disabled>Select Facility</option>
          <option>Computer Lab 1</option>
          <option>Room 203</option>
          <option>Projector A</option>
        </select>
        <input type="date" class="border rounded p-2" />
        <input type="text" placeholder="Purpose" class="border rounded p-2" />
        <input type="time" class="border rounded p-2" />
        <input type="time" class="border rounded p-2" />
        <select class="border rounded p-2">
          <option>Pending</option>
          <option>Approved</option>
          <option>Rejected</option>
        </select>
        <div class="md:col-span-3">
          <button class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">Submit Booking</button>
        </div>
      </form>

      <!-- Booking Table -->
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200 text-left">
            <th class="p-3">Facility</th>
            <th class="p-3">Date</th>
            <th class="p-3">Time</th>
            <th class="p-3">Purp

      <!-- Facilities Management -->
    <section class="bg-white rounded-xl shadow p-6 mb-8">
      <h2 class="text-xl font-semibold mb-4">Facilities</h2>

      <!-- Add Facility Form -->
      <form class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <input type="text" placeholder="Facility Name" class="border rounded p-2" />
        <select class="border rounded p-2">
          <option>Classroom</option>
          <option>Laboratory</option>
          <option>Auditorium</option>
          <option>Equipment</option>
        </select>
        <select class="border rounded p-2">
          <option>Available</option>
          <option>Under Maintenance</option>
        </select>
        <div class="md:col-span-3">
          <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Add Facility</button>
        </div>
      </form>

      <!-- Facilities Table -->
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200 text-left">
            <th class="p-3">Facility Name</th>
            <th class="p-3">Category</th>
            <th class="p-3">Status</th>
            <th class="p-3">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-3">Room 201</td>
            <td class="p-3">Classroom</td>
            <td class="p-3 text-green-600 font-medium">Available</td>
            <td class="p-3 space-x-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</button>
              <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
            </td>
          </tr>
          <tr class="border-b">
            <td class="p-3">Chemistry Lab</td>
            <td class="p-3">Laboratory</td>
            <td class="p-3 text-yellow-600 font-medium">Under Maintenance</td>
            <td class="p-3 space-x-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</button>
              <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </section>

  </main>

</body>
</html>
