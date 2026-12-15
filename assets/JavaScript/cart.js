$(document).ready(function () {
    function showQuantity(control, qty) {
        control.data("qty", qty);
        control.find(".add-to-cart").prop("hidden", qty > 0);
        control.find(".cart-stepper").prop("hidden", qty < 1);
        control.find(".step-qty").text(qty);
    }

    function changeCart(control, data, newQty) {
        const buttons = control.find("button").prop("disabled", true);
        $.ajax({
            url: "/public/index.php?page=cart",
            method: "post",
            dataType: "json",
            data: $.extend({ product_id: control.data("id") }, data),
            success: function (res) {
                $(".cart-count").text(res.cart_count).prop("hidden", res.cart_count < 1);
                $(".cart-link").attr("aria-label", "Cart, " + res.cart_count + " items");
                showQuantity(control, res.quantity ?? newQty);
            },
            error: function (jqXHR) {
                if (jqXHR.status === 401) {
                    location.href = "/public/index.php?page=users/login";
                    return;
                }
                alert(jqXHR.responseJSON?.message ?? "Could not update the cart");
            },
            complete: function () {
                buttons.prop("disabled", false);
            }
        })
    }

    $(".cart-control").on("click", ".add-to-cart, .step-plus", function () {
        const control = $(this).closest(".cart-control");
        changeCart(control, { action: "add", quantity: 1 });
    });

    $(".cart-control").on("click", ".step-minus", function () {
        const control = $(this).closest(".cart-control");
        const qty = Number(control.data("qty"));
        if (qty > 1) {
            changeCart(control, { action: "update", quantity: qty - 1 }, qty - 1);
        } else {
            changeCart(control, { action: "remove" }, 0);
        }
    });

    $(".buy-again").on("click", function () {
        const btn = $(this).prop("disabled", true);
        $.ajax({
            url: "/public/index.php?page=cart",
            method: "post",
            dataType: "json",
            data: { action: "add", product_id: btn.data("id"), quantity: btn.data("qty") },
            success: function (res) {
                $(".cart-count").text(res.cart_count).prop("hidden", res.cart_count < 1);
                $(".cart-link").attr("aria-label", "Cart, " + res.cart_count + " items");
                btn.text("Added to cart ").addClass("is-added");
                setTimeout(function () { btn.text("Buy again").removeClass("is-added").prop("disabled", false); }, 2000);
            },
            error: function (jqXHR) {
                btn.prop("disabled", false);
                if (jqXHR.status === 401) {
                    location.href = "/public/index.php?page=users/login";
                    return;
                }
                alert(jqXHR.responseJSON?.message ?? "Could not add the item to the cart");
            }
        });
    });

    const cart = $("#cart-list");
    if (!cart.length) return;
    const cartUrl = "/public/index.php?page=cart";

    function updateBadge(count) {
        $(".cart-count").text(count).prop("hidden", count < 1);
        $(".cart-link").attr("aria-label", "Cart, " + count + " items");
        $(".page-heading .intro").text(count + (count === 1 ? " item" : " items"));
    }

    function refreshTotals() {
        let total = 0, ids = [];
        cart.find(".cart-item").each(function () {
            const row = $(this);
            const subtotal = row.data("price") * Number(row.find(".item-qty").val());
            row.find(".cart-item-subtotal span").text(subtotal);
            row.toggleClass("is-unselected", !row.find(".item-check").prop("checked"));
            if (row.find(".item-check").prop("checked")) {
                total += subtotal;
                ids.push(row.data("id"));
            }
        });
        const all = cart.find(".item-check");
        $("#select-all").prop("checked", all.length > 0 && all.filter(":checked").length === all.length);
        $("#cart-total").text(total);
        $("#selected-count").text(ids.length);
        const btn = $("#purchase-btn");
        btn.attr("href", "/public/index.php?page=payment&items=" + ids.join(","));
        btn.toggleClass("is-disabled", ids.length === 0).attr("aria-disabled", ids.length === 0);
    }

    function fail(jqXHR, fallback) {
        if (jqXHR.status === 401) {
            location.href = "/public/index.php?page=users/login";
            return;
        }
        alert(jqXHR.responseJSON?.message ?? fallback);
    }

    $("#select-all").on("change", function () {
        cart.find(".item-check").prop("checked", this.checked);
        refreshTotals();
    });
    cart.on("change", ".item-check", refreshTotals);

    cart.on("change", ".item-qty", function () {
        const select = $(this);
        const row = select.closest(".cart-item");
        const previous = select.data("previous") ?? select.find("option[selected]").val();
        select.prop("disabled", true);
        $.ajax({
            url: cartUrl, method: "post", dataType: "json",
            data: { action: "update", product_id: row.data("id"), quantity: select.val() },
            success: function (res) {
                select.data("previous", select.val());
                updateBadge(res.cart_count);
                refreshTotals();
            },
            error: function (jqXHR) {
                select.val(previous);
                fail(jqXHR, "Could not change the quantity");
            },
            complete: function () { select.prop("disabled", false); }
        });
    });

    cart.on("click", ".item-remove", function () {
        const row = $(this).closest(".cart-item");
        $(this).prop("disabled", true);
        $.ajax({
            url: cartUrl, method: "post", dataType: "json",
            data: { action: "remove", product_id: row.data("id") },
            success: function (res) {
                row.remove();
                updateBadge(res.cart_count);
                if (!cart.find(".cart-item").length) {
                    location.reload();
                    return;
                }
                refreshTotals();
            },
            error: function (jqXHR) {
                row.find(".item-remove").prop("disabled", false);
                fail(jqXHR, "Could not remove the item");
            }
        });
    });

    $("#empty-cart").on("click", function () {
        if (!confirm("Remove all items from your cart?")) return;
        const btn = $(this).prop("disabled", true);
        $.ajax({
            url: cartUrl, method: "post", dataType: "json",
            data: { action: "clear" },
            success: function () {
                location.reload();
            },
            error: function (jqXHR) {
                btn.prop("disabled", false);
                fail(jqXHR, "Could not empty the cart");
            }
        });
    });

    $("#delete-selected").on("click", function () {
        const rows = cart.find(".cart-item").filter(function () {
            return $(this).find(".item-check").prop("checked");
        });
        if (!rows.length) {
            alert("Select at least one item to delete");
            return;
        }
        if (!confirm("Delete " + rows.length + " selected item" + (rows.length === 1 ? "" : "s") + " from your cart?")) return;
        const btn = $(this).prop("disabled", true);
        $.ajax({
            url: cartUrl, method: "post", dataType: "json",
            data: { action: "remove_selected", product_ids: rows.map(function () { return $(this).data("id"); }).get() },
            success: function (res) {
                rows.remove();
                updateBadge(res.cart_count);
                if (!cart.find(".cart-item").length) {
                    location.reload();
                    return;
                }
                refreshTotals();
            },
            error: function (jqXHR) { fail(jqXHR, "Could not delete the selected items"); },
            complete: function () { btn.prop("disabled", false); }
        });
    });

    $("#purchase-btn").on("click", function (e) {
        if ($(this).hasClass("is-disabled")) {
            e.preventDefault();
            alert("Select at least one item to purchase");
        }
    });

    refreshTotals();
})
