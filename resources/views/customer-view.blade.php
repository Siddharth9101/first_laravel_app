<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <div class="w-full flex justify-end container mx-auto">
        <a href="{{route('customer.create')}}">
            <button class="py-2 px-3 rounded bg-blue-500 text-white">Add</button>
        </a>
    </div>
<div class="relative overflow-x-auto container mx-auto">
    <table class="w-full text-sm text-left rtl:text-right">
        <thead class="text-xs uppercase">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Name
                </th>
                <th scope="col" class="px-6 py-3">
                    Email
                </th>
                <th scope="col" class="px-6 py-3">
                    Gender
                </th>
                <th scope="col" class="px-6 py-3">
                    Address
                </th>
                <th scope="col" class="px-6 py-3">
                    Country
                </th>
                <th scope="col" class="px-6 py-3">
                    State
                </th>
                <th scope="col" class="px-6 py-3">
                    DOB
                </th>
                <th scope="col" class="px-6 py-3">
                    Status
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $customer)
            <tr class="border-b border-gray-200">
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{$customer->name}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{$customer->email}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    @if($customer->gender == "M")
                        Male
                    @else
                        Female
                    @endif
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{$customer->address}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{$customer->country}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{$customer->state}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    {{get_formatted_date($customer->dob, "d-M-Y")}}
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    @if($customer->status == "1")
                        <span class="p-1 rounded-full bg-green-500 text-xs text-thin">Active</span>
                    @else
                        <span class="p-2 rounded-full bg-red-500 text-xs text-thin">Inactive</span>
                    @endif
                </th>
                <th scope="row" class="px-6 py-4 font-medium whitespace-nowrap">
                    <a href="{{url('/customer/delete')}}/{{$customer->id}}">
                        <button class="py-2 px-3 bg-red-500 text-white rounded">Del</button>
                    </a>
                    <a href="{{route('customer.edit', ['id' => $customer->id])}}">
                        <button class="py-2 px-3 bg-blue-500 text-white rounded">Edit</button>
                    </a>
                </th>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>