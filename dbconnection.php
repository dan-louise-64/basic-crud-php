<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Database Connection</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

  <!-- Add form -->
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
    Add Person
  </button>

  <!-- Add Modal -->
  <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="AddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="AddModalLabel">Add Person</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="api/adddata.php" method="POST">
          <div class="modal-body">

            <label for="add_first_name" class="form-label">First name:</label>
            <input type="text" class="form-control" id="add_first_name" name="add_first_name" required /><br />

            <label for="add_last_name" class="form-label">Last name:</label>
            <input type="text" class="form-control" id="add_last_name" name="add_last_name" required /><br />

            <label for="add_age" class="form-label">Age:</label>
            <input type="number" class="form-control" id="add_age" name="add_age" required /><br />

            <label for="add_gender" class="form-label">Gender:</label><br />
            <input type="radio" class="form-check-input" id="add_male" name="add_gender" value="M" required />
            <label for="add_male" class="form-check-label">Male</label><br />
            <input type="radio" class="form-check-input" id="add_female" name="add_gender" value="F" required />
            <label for="add_female" class="form-check-label">Female</label><br />

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <input type="submit" class="btn btn-primary" value="Add to list">
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Update Modal -->
  <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="UpdateModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="UpdateModalLabel">Update Person</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="api/updatedata.php" method="POST">
          <div class="modal-body">

            <label for="update_first_name" class="form-label">First name:</label>
            <input type="text" class="form-control" id="update_first_name" name="update_first_name" required /><br />

            <label for="update_last_name" class="form-label">Last name:</label>
            <input type="text" class="form-control" id="update_last_name" name="update_last_name" required /><br />

            <label for="update_age" class="form-label">Age:</label>
            <input type="number" class="form-control" id="update_age" name="update_age" required /><br />

            <label for="update_gender" class="form-label">Gender:</label><br />
            <input type="radio" class="form-check-input" id="update_male" name="update_gender" value="M" required />
            <label for="update_male" class="form-check-label">Male</label><br />
            <input type="radio" class="form-check-input" id="update_female" name="update_gender" value="F" required />
            <label for="update_female" class="form-check-label">Female</label><br />

            <input type="hidden" class="form-control" id="update_user_id" name="update_user_id" readonly /><br />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <input type="submit" class="btn btn-primary" value="Update Data">
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Delete Modal -->
  <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="DeleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="DeleteModalLabel">Delete Person</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="api/deletedata.php" method="POST">
          <div class="modal-body">
            <label for="delete_first_name" class="form-label">First name:</label>
            <input type="text" class="form-control" id="delete_first_name" name="delete_first_name" readonly /><br />

            <label for="delete_last_name" class="form-label">Last name:</label>
            <input type="text" class="form-control" id="delete_last_name" name="delete_last_name" readonly /><br />

            <label for="delete_age" class="form-label">Age:</label>
            <input type="number" class="form-control" id="delete_age" name="delete_age" readonly /><br />

            <label for="delete_gender" class="form-label">Gender:</label><br />
            <input type="radio" class="form-check-input" id="delete_male" name="delete_gender" value="M" readonly />
            <label for="delete_male" class="form-check-label">Male</label><br />
            <input type="radio" class="form-check-input" id="delete_female" name="delete_gender" value="F" readonly />
            <label for="delete_female" class="form-check-label">Female</label><br />

            <input type="hidden" class="form-control" id="delete_user_id" name="delete_user_id" readonly /><br />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <input type="submit" class="btn btn-danger" value="Delete">
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="mytable" id="mytable">
    Table of Data
  </div>

  <script>
    const mytable = document.getElementById("mytable");

    // fetch data from the database
    fetch('./api/getdata.php')
      .then(res => res.json())
      .then(data => {
        var data_db = "<table class=\"table\"><tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Action</th><tr>";

        data.forEach(item => {
          const itemData = JSON.stringify(item).replace(/"/g, '&quot;');
          data_db += "<tr><td>" +
            `${item.user_id}</td><td>
              ${item.first_name} ${item.last_name}</td><td>
              ${item.age}</td><td>
              ${item.gender}</td><td>
              <button type="button" class="btn btn-success" onclick="updateData('${itemData}')">Update</button>
              <button type="button" class="btn btn-danger" onclick="deleteData('${itemData}')">Delete</button></td></tr>`;

        });
        data_db += "</table>";
        console.log(data);
        mytable.innerHTML = data_db;
      })
      .catch(err => console.error(err))

    // This function populates all the input fields of into the data of the row you want to update
    function updateData(update_data_json) {
      const update_data = JSON.parse(update_data_json);

      document.getElementById("update_user_id").value = update_data.user_id;
      document.getElementById("update_first_name").value = update_data.first_name;
      document.getElementById("update_last_name").value = update_data.last_name;
      document.getElementById("update_age").value = update_data.age;

      const radio = document.querySelector(`input[name="update_gender"][value="${update_data.gender}"]`);
      if (radio) {
        radio.checked = true;
      }

      const updateModal = new bootstrap.Modal(document.getElementById('updateModal'));
      updateModal.show();

      console.log()
    }

    // This function populates all the input fields of into the data of the row you want to delete
    function deleteData(delete_data_json) {
      const delete_data = JSON.parse(delete_data_json);

      document.getElementById("delete_user_id").value = delete_data.user_id;
      document.getElementById("delete_first_name").value = delete_data.first_name;
      document.getElementById("delete_last_name").value = delete_data.last_name;
      document.getElementById("delete_age").value = delete_data.age;

      const radio = document.querySelector(`input[name="delete_gender"][value="${delete_data.gender}"]`);
      if (radio) {
        radio.checked = true;
      }

      const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
      deleteModal.show();

      console.log()
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>