$(document).ready(function () {
    const url = "/public/index.php?page=admin/products";

    function fail(jqXHR, fallback) {
        alert(jqXHR.responseJSON?.message ?? fallback);
    }

    function send(form, fallback) {
        $.ajax({
            url: url,
            method: "post",
            data: new FormData(form),
            processData: false,
            contentType: false,
            success: function () {
                location.reload();
            },
            error: function (jqXHR) {
                fail(jqXHR, fallback);
            }
        })
    }

    $("#category-filter").on("change", function () {
        const id = $(this).val();
        location.href = url + (id ? "&category_id=" + id : "");
    })

    $("#add-form").on("submit", function (e) {
        e.preventDefault();
        send(this, "Could not add product");
    })

    $("#products").on("click", ".update-btn", function () {
        const row = $(this).closest("tr");
        const form = $("#edit-form");
        form.find("[name=id]").val(row.data("id"));
        form.find("[name=name]").val(row.data("name"));
        form.find("[name=description]").val(row.data("description"));
        form.find("[name=price]").val(row.data("price"));
        form.find("[name=category_id]").val(row.data("category"));
        form.find("[name=image]").val("");
        $("#edit-dialog")[0].showModal();
    })

    $("#edit-cancel").on("click", function () {
        $("#edit-dialog")[0].close();
    })

    $("#edit-form").on("submit", function (e) {
        e.preventDefault();
        send(this, "Could not update product");
    })

    $("#products").on("click", ".delete-btn", function () {
        const row = $(this).closest("tr");
        if (!confirm("Remove product \"" + row.data("name") + "\"?")) {
            return;
        }
        $.ajax({
            url: url,
            method: "post",
            data: { id: row.data("id"), action: "delete" },
            success: function () {
                location.reload();
            },
            error: function (jqXHR) {
                fail(jqXHR, "Could not remove product");
            }
        })
    })

    function refreshSelection() {
        const checks = $("#products .row-check");
        const selected = checks.filter(":checked").length;
        $("#selected-count").text(selected + " selected");
        $("#delete-selected").prop("disabled", selected === 0);
        $("#select-all").prop("checked", checks.length > 0 && selected === checks.length).prop("indeterminate", selected > 0 && selected < checks.length);
    }

    $("#select-all").on("change", function () {
        $("#products .row-check").prop("checked", this.checked);
        refreshSelection();
    })

    $("#products").on("change", ".row-check", refreshSelection);

    $("#delete-selected").on("click", function () {
        const ids = $("#products .row-check:checked").closest("tr").map(function () {
            return $(this).data("id");
        }).get();
        if (ids.length === 0 || !confirm("Remove " + ids.length + " selected products?")) {
            return;
        }
        $.ajax({
            url: url,
            method: "post",
            data: { ids, action: "delete_many" },
            success: function () {
                location.reload();
            },
            error: function (jqXHR) {
                fail(jqXHR, "Could not remove products");
            }
        })
    })
})
