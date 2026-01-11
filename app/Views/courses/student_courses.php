<div class="row justify-content-center" style="min-height: 100vh;">
    <div class="col-md-8 col-lg-6">
        <div class="card mt-5">
            <div class="card-header">
                <h4>Student Courses</h4>
            </div>
            <div class="card-body">
                <table id="table" class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>Reg. No</th> <!-- Students Reg. No -->
                        <th>Student Name</th> <!-- Name with Initials -->
                        <th>Course Code</th>
                        <th>Course Title</th>
                    </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="card mt-5">
            <div class="card-header">
                <h4>Add Student Courses</h4>
            </div>
            <div class="card-body">
                <form id='user_form' method="POST">

                    <div class="modal-body">

                        <div class="row">

                            <div class="col-6">

                                <div class="form-group">
                                    <!-- Student's registration number should be displayed in the dropdown -->
                                    <label for="student">Student<span class="text-danger"> *</span></label>
                                    <select name="student_id" class="form-control" id="student_id">
                                        <option value=" " selected>Choose...</option>
                                    </select>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">
                                    <!-- Course code should be displayed in the dropdown -->
                                    <label for="course">Course<span class="text-danger"> *</span></label>
                                    <select name="course_id" class="form-control" id="course_id">
                                        <option value=" " selected>Choose...</option>
                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <input type="hidden" name="hidden_id" id="hidden_id" />
                    <input type="hidden" name="action" id="action" value="Add" />
                    <input type="submit" name="submit" id="submit" class="btn btn-success" value="Add" />

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('#table').DataTable();
</script>
