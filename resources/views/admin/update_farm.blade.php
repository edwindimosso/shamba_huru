<!DOCTYPE html>
<html>
<head>
    <base href="/public">
    @include('admin.css')
    <style type="text/css">
        label {
            display: inline-block;
            width: 200px;
        }
        .dimosso {
            padding-top: 30px;
        }
        .center {
            padding-top: 40px;
            text-align: center;
        }
    </style>
</head>
<body>
    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="center">
                    <h1 style="font-size: 40px; font-weight: bold;">Update Farm</h1>

                    <?php
                    // Database connection settings
                    $servername = "localhost";
                    $username = "root"; // Replace with your MySQL username
                    $password = ""; // Replace with your MySQL password
                    $dbname = "shamba_huru";

                    // Create connection
                    $conn = new mysqli($servername, $username, $password, $dbname);

                    // Check connection
                    $moistureStatus = "Normal"; // Default value
                    if ($conn->connect_error) {
                        error_log("Database connection failed: " . $conn->connect_error);
                    } else {
                        // Fetch the latest moisture status
                        $sql = "SELECT moisture_status FROM sensor_data WHERE id = 1";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            $moistureStatus = $row['moisture_status'];
                            // Validate status
                            $validStatuses = ['Low', 'Normal', 'High'];
                            if (!in_array($moistureStatus, $validStatuses)) {
                                error_log("Invalid moisture_status in database: " . $moistureStatus);
                                $moistureStatus = "Normal";
                                // Update database to fix invalid status
                                $updateSql = "INSERT INTO sensor_data (id, moisture_status) VALUES (1, ?) ON DUPLICATE KEY UPDATE moisture_status = ?";
                                $stmt = $conn->prepare($updateSql);
                                $stmt->bind_param("ss", $moistureStatus, $moistureStatus);
                                $stmt->execute();
                                $stmt->close();
                            }
                        } else {
                            error_log("No data found in sensor_data, initializing with Normal");
                            // Insert default row
                            $insertSql = "INSERT INTO sensor_data (id, moisture_status) VALUES (1, ?)";
                            $stmt = $conn->prepare($insertSql);
                            $stmt->bind_param("s", $moistureStatus);
                            $stmt->execute();
                            $stmt->close();
                        }
                        $conn->close();
                    }
                    ?>

                    <form action="{{ url('edit_farm', $data->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="dimosso">
                            <label for="location">Farm Location</label>
                            <input type="text" name="location" id="location" value="{{ $data->room_title }}" required>
                        </div>
                        <div class="dimosso">
                            <label for="description">Description</label>
                            <textarea name="description" id="description">{{ $data->description }}</textarea>
                        </div>
                        <div class="dimosso">
                            <label for="price">Price</label>
                            <input type="text" name="price" id="price" value="{{ $data->price }}" required>
                        </div>
                        <div class="dimosso">
                            <label for="available">Available</label>
                            <select name="available" id="available" required>
                                <option value="{{ $data->wifi }}" selected>{{ $data->wifi }}</option>
                                <option value="Yes">YES</option>
                                <option value="No">NO</option>
                            </select>
                        </div>
                        <div class="dimosso">
                            <label for="moisture_status">From Sensor</label>
                            <input type="text" name="moisture_status" id="moisture_status" value="{{ $moistureStatus }}" readonly>
                        </div>
                        <div class="dimosso">
                            <label for="current_image">Current Image</label>
                            <img style="margin: auto" width="100" src="/room/{{ $data->image }}">
                        </div>
                        <div class="dimosso">
                            <label for="image">Upload Image</label>
                            <input type="file" name="image" id="image">
                        </div>
                        <div class="dimosso">
                            <input class="btn btn-primary" type="submit" value="Update Farm">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('admin.footer')
</body>
</html>