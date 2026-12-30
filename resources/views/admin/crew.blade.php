<x-layouts.dashboard :navmenu="$navmenu">


<div class="modal fade" id="editCrewModal" tabindex="-1" aria-labelledby="editCrewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modalTitle">Edit Crew</h4>
            </div>
            <div class="modal-body">
                <form id="editCrewForm" class="needs-validation" novalidate method="post" action="/dashboard/crew/save" enctype="multipart/form-data">
@csrf
                    <input type="hidden" id="CrewId" name="id">

                    <div class="mb-3 text-center">
                        <img id="previewImage" src="" alt="No Image"
                            class="img-thumbnail"
                            style="width: 319px; height: 508px; object-fit: cover;"></img>

                    </div>

                    <div class="mb-3">
                        <label for="CrewImage" class="form-label">Crew Image</label>
                        <p class="text-primary" style="font-size: smaller; font-style:italic">Max 2MB, jpg/jpeg/png/webp</p>
                        <input type="file" class="form-control" id="CrewImage" name="image" accept="image/*" required>
                        <div class="invalid-feedback">Please upload a file.</div>
                    </div>

                    <div class="mb-3">
                        <label for="CrewName" class="form-label">Crew Name</label>
                        <input type="text" class="form-control" id="CrewName" name="name" required>
                        <div class="invalid-feedback">Please enter your name.</div>
                    </div>

                    <div class="mb-3">
                        <label for="CrewRole" class="form-label">Crew Role</label>
                        <select class="form-select" id="CrewRole" name="role" required>
                            @foreach ($roleList as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">Please select a category.</div>
                    </div>

                    <div class="mb-3">
                        <label for="CrewExtraRole" class="form-label">Jabatan tambahan (opsional)</label>
                        <select class="form-select" id="CrewExtraRole" name="extra_role">
                            <option value="">— Tidak ada —</option>
                            @foreach ($roleList as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="CrewAbout" class="form-label">About</label>
                        <textarea class="form-control" id="CrewAbout" name="about" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="CrewInstagramLink" class="form-label">Instagram Link</label>
                        <input type="text" class="form-control" id="CrewInstagramLink" name="instagram_link">
                    </div>

                    <div class="mb-3">
                        <label for="CrewLinkedinLink" class="form-label">LinkedIn Link</label>
                        <input type="text" class="form-control" id="CrewLinkedinLink" name="linkedin_link">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bulkUpdateCrewModal" tabindex="-1" aria-labelledby="bulkUpdateCrewModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="bulkUpdateCrewModalLabel">Bulk Update Crew</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="needs-validation" novalidate method="post" action="/dashboard/crew/bulk-update" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <ol class="ps-3 mb-3">
                        <li class="mb-2">
                            Download template Excel berisi seluruh data crew saat ini:
                            <div class="mt-2">
                                <a href="/dashboard/crew/bulk-template" class="btn btn-outline-primary btn-sm">
                                    Download Template (.xlsx)
                                </a>
                            </div>
                        </li>
                        <li class="mb-2">
                            Isi atau ubah kolom <code>name</code>, <code>role</code>, <code>extra_role</code>, <code>about</code>, <code>instagram_link</code>, dan <code>linkedin_link</code>. Jangan ubah kolom <code>id</code>. Lihat sheet <strong>Daftar Role</strong> untuk daftar jabatan yang valid.
                        </li>
                        <li>
                            Unggah kembali file <code>.xlsx</code> yang sudah diisi di bawah ini.
                        </li>
                    </ol>

                    <div class="mb-2">
                        <label for="bulkCrewFile" class="form-label">File Template (.xlsx)</label>
                        <input type="file" class="form-control" id="bulkCrewFile" name="file" accept=".xlsx,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                        <div class="invalid-feedback">Pilih file .xlsx terlebih dahulu.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload &amp; Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--begin::Container-->
<div class="container-fluid">
    <!--begin::Row-->
    <div class="row g-4">
        <div class="col-12 text-end mb-3">
            <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#bulkUpdateCrewModal">Bulk Update</button>
            <button type="button" id="createCrewBtn" onclick="changeTitle('Create Crew', true)" class="btn btn-success">Create new Crew</button>
        </div>
        <div class="col-12">
            <div class="callout callout-info">
                Use the Create new crew to upload your crew with accurate information, or use Bulk Update to edit multiple crew profiles via Excel.
            </div>
        </div>
        @if (session('bulk_errors'))
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show mb-0" role="alert">
                    <strong>Bulk update dibatalkan. Perbaiki baris berikut lalu unggah ulang:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach (session('bulk_errors') as $bulkError)
                            <li>{{ $bulkError }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        <div class="row justify-content-start mt-4">
            <div class="col-4">
                <select class="form-select" onchange="location = '/dashboard/crew/filter/' + encodeURIComponent(this.value);">
                    <option value="All" {{ ($activefilter === 'All') ? 'selected' : '' }}>All</option>
                    @foreach ($roleList as $role)
                        <option value="{{ $role }}" {{ ($activefilter === $role) ? 'selected' : '' }}>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>


        @foreach ($crews as $crew)
            <div class="col-lg-2 col-sm-4 col-6">
                <div class="card m-1 h-100">
                    <img class="card-img-top" src="/assets/uploads/{{ $crew['image'] }}" style="object-fit: cover;" alt="Card image cap">
                    <div class="card-body">
                        <p class="card-text"><b>{{ $crew['name'] }}</b></p>
                        @if ($crew['extra_role'])
                            <p class="card-text"><small class="text-muted">+ {{ $crew['extra_role'] }}</small></p>
                        @endif
                    </div>
                    <div class="card-footer d-flex justify-content-center justify-content-md-end">
                        <div class="btn-group" role="group">
                            <button onclick="changeTitle('Edit Crew',false)" class="btn btn-warning edit-Crew mx-1"
                                data-id="{{ $crew['id'] }}"
                                data-name="{{ $crew['name'] }}"
                                data-role="{{ $crew['role'] }}"
                                data-extrarole="{{ $crew['extra_role'] }}"
                                data-about="{{ $crew['about'] }}"
                                data-image="{{ $crew['image'] }}"
                                data-instagramlink="{{ isset($crew['instagram_link']) ? $crew['instagram_link'] : '' }}"
                                data-linkedinlink="{{ isset($crew['linkedin_link']) ? $crew['linkedin_link'] : '' }}">
                                Edit
                            </button>
                            <button onclick="deleteConfirmation({{ $crew['id'] }})" class="btn btn-danger mx-1">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-12">
            {{ $pager->links() }}
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {


        const modalElement = document.getElementById("editCrewModal");
        const formElement = document.getElementById("editCrewForm");

        document.getElementById("createCrewBtn")?.addEventListener("click", function(event) {
            event.preventDefault();

            formElement.classList.remove("was-validated");
            document.getElementById("CrewId").value = "";
            document.getElementById("CrewName").value = "";
            document.getElementById("CrewRole").selectedIndex = 0;
            document.getElementById("CrewExtraRole").value = "";
            document.getElementById("CrewAbout").value = "";
            document.getElementById("CrewInstagramLink").value = "";
            document.getElementById("CrewLinkedinLink").value = "";
            document.getElementById("CrewImage").value = "";
            document.getElementById("previewImage").src = "";

            bootstrap.Modal.getOrCreateInstance(modalElement).show();
        });

        document.querySelectorAll(".edit-Crew").forEach(button => {
            button.addEventListener("click", function(event) {
                event.preventDefault();

                formElement.classList.remove("was-validated");
                document.getElementById("CrewId").value = this.getAttribute("data-id") || "";
                document.getElementById("CrewName").value = this.getAttribute("data-name") || "";
                document.getElementById("CrewRole").value = this.getAttribute("data-role") || "";
                document.getElementById("CrewExtraRole").value = this.getAttribute("data-extrarole") || "";
                document.getElementById("CrewAbout").value = this.getAttribute("data-about") || "";
                document.getElementById("CrewInstagramLink").value = this.getAttribute("data-instagramlink") || "";
                document.getElementById("CrewLinkedinLink").value = this.getAttribute("data-linkedinlink") || "";
                document.getElementById("CrewImage").value = "";

                const imageName = this.getAttribute("data-image");
                document.getElementById("previewImage").src = imageName ? "/assets/uploads/" + imageName : "";

                bootstrap.Modal.getOrCreateInstance(modalElement).show();
            });
        });

        document.getElementById("CrewImage").addEventListener("change", function(event) {
            let file = event.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById("previewImage").src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>

<script>
    function changeTitle(newTitle, isCreate) {
        let titleField = document.getElementById("modalTitle");
        let input = document.getElementById("CrewImage");

        if (titleField) {
            titleField.innerText = newTitle;
        }

        if (input) {
            let invalidFeedback = input.nextElementSibling;

            if (isCreate) {
                input.setAttribute("required", "required");
            } else {
                input.removeAttribute("required");
            }

            if (invalidFeedback && invalidFeedback.classList.contains("invalid-feedback")) {
                invalidFeedback.style.display = isCreate ? "" : "none";
            }

            if (!isCreate) {
                input.classList.remove("is-invalid");
            }
        }
    }


    function deleteConfirmation(id) {
        let deleteUrl = "/dashboard/crew/delete/" + id;

        if (confirm("Are you sure you want to delete this Crew?")) {
            window.location.href = deleteUrl;
        }
    }
</script>
</x-layouts.dashboard>