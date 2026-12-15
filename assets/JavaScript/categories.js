$(document).ready(function () {
    const url = "/public/index.php?page=admin/dashboard";

    $("#add").click(function () {
        let name = $("#name").val();
        $.ajax({
            url: url,
            method: "post",
            data: { name, action: "add" },
            success: function (res) {
                console.log(res);
                location.reload();
            },
            error: function (jqXHR) {
                alert(jqXHR.responseJSON?.message ?? "Could not add category");
            }
        })
    })

    function refreshSelection() {
        const checks = $("#categories .row-check");
        const selected = checks.filter(":checked").length;
        $("#selected-count").text(selected + " selected");
        $("#delete-selected").prop("disabled", selected === 0);
        $("#select-all").prop("checked", checks.length > 0 && selected === checks.length).prop("indeterminate", selected > 0 && selected < checks.length);
    }

    $("#select-all").on("change", function () {
        $("#categories .row-check").prop("checked", this.checked);
        refreshSelection();
    })

    $("#categories").on("change", ".row-check", refreshSelection);

    $("#delete-selected").click(function () {
        const rows = $("#categories .row-check:checked").closest("tr");
        const ids = rows.map(function () { return $(this).data("id"); }).get();
        if (ids.length === 0 || !confirm("Delete " + ids.length + " selected categories?")) {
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
                alert(jqXHR.responseJSON?.message ?? "Could not delete categories");
            }
        })
    })

    $("#categories").on("click", ".update-btn", function () {
        const row = $(this).closest("tr");
        const current = row.find(".category-title").text();
        const name = prompt("New category name:", current);
        if (name === null || name.trim() === "" || name.trim() === current) {
            return;
        }
        $.ajax({
            url: url,
            method: "post",
            data: { id: row.data("id"), name: name.trim(), action: "update" },
            success: function () {
                row.find(".category-title").text(name.trim());
            },
            error: function (jqXHR) {
                alert(jqXHR.responseJSON?.message ?? "Could not update category");
            }
        })
    })

    $("#categories").on("click", ".delete-btn", function () {
        const row = $(this).closest("tr");
        if (!confirm("Delete category \"" + row.find(".category-title").text() + "\"?")) {
            return;
        }
        $.ajax({
            url: url,
            method: "post",
            data: { id: row.data("id"), action: "delete" },
            success: function () {
                row.remove();
                if ($("#categories tbody tr").length === 0) {
                    location.reload();
                }
            },
            error: function (jqXHR) {
                alert(jqXHR.responseJSON?.message ?? "Could not delete category");
            }
        })
    })
})
