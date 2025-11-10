<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body class="bg-secondary-subtle container">
    <div class="border border-secondary-subtle rounded shadow-sm my-5">
        <h2 class="text-primary text-bold text-center">{{$title}}</h2>
        <form action="{{$url}}" method="post" class="p-3">
            @csrf
           <div class="row">
                <x-customer-input name="name" type="text" label="Name" :value="$customer->name" />
                <x-customer-input name="email" type="email" label="Email" :value="$customer->email" />
            </div>
            <div class="row">
                <x-customer-input name="password" type="password" label="Password" />
                <x-customer-input name="confirm-password" type="password" label="Confirm Password" />
            </div>

            <div class="row">
                <x-customer-input name="country" type="text" label="Country" :value="$customer->country" />
                <x-customer-input name="state" type="text" label="State" :value="$customer->state" />
            </div>

            <div class="row">
                <div class="form-group col">
                    <label for="address">Address</label>
                    <textarea row="5" class="form-control" id="address" name="address">{{$customer->address}}</textarea>
                </div>
            </div>

            <div class="row">
                <div class="col d-flex gap-4 py-2">
                    <label for="" class="mr-3">Gender</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="male" value="M"
                        {{$customer->gender == "M" ? "checked" : ""}}>
                        <label class="form-check-label" for="male">
                            Male
                        </label>
                    </div>
                        <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="female" value="F" {{$customer->gender == "F" ? "checked" : ""}}>
                        <label class="form-check-label" for="female">
                            Female
                        </label>
                    </div>
                </div>
                <div class="col form-date">
                <label for="DOB">DOB</label>
                <input type="date" name="dob" id="DOB" class="form-control" value="{{$customer->dob}}">
            </div>

            <div class="row">
                <button type="submit" class="btn btn-primary my-3">Submit</button>
            </div>
            </div>
        </form> 
    </div>
</body>
</html>