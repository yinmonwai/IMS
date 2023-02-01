<!DOCTYPE html>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Myino API Testing</title>
</head>

<body>
    <form action="{{ route('fetchPhaseIData') }}" method="post">
        @csrf
        <div style="width: 50%; margin-top: 180px; margin-left: 380px; padding: 20px; border: 1px solid black;">
            <h4>MyIno API Testing</h4>
            <div class="form-group mt-4">
                <label>Start Date</label>
                <input type="date" name="startDate" class="form-control">
            </div>
            <div class="form-group my-2">
                <label>End Date</label>
                <input type="date" class="form-control" name="endDate">
            </div>
            <button type="submit" class="btn btn-primary mt-2" name="btnsubmit">Get Data</button>
        </div>

    </form>
</body>

</html>
