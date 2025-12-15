// Variable global accesible por todo el archivo
var queryStringObject = {};

$(document).ready(function () {
    let debounceTimer;
    let isLoading = false;

    // Initialize filters if they exist
    if ($(".filtertrue").length > 0) {
        RefreshFilters("no");
        popTriggerList();
    }

    // Handle filter checkbox clicks
    $(document).on("click", ".filterAjax", function () {
        if (isLoading) return;

        const name = $(this).attr("name");
        const val = $(this).val();
        const $tt = $("#AppenderLinks");

        // Special handling for price filters
        if (
            name === "price" &&
            $(document).find(
                '.inlineFilterLink[id*="RemoveFilter-"][data-name="price"]'
            ).length > 0
        ) {
            $(
                '.inlineFilterLink[id*="RemoveFilter-"][data-name="price"]'
            ).trigger("click");
        }

        // Update filter display
        $(".filterAjax").each(function () {
            const v = $(this).val();
            if (v === val && $(this).is(":checked")) {
                $tt.prepend(
                    `<a data-target="${val}" id="RemoveFilter-${val}" href="javascript:void(0);" 
                    class="inlineFilterLink" data-name="${name}">${val}<span class="ion-close"></span></a>`
                );
            } else if (v === val && !$(this).is(":checked")) {
                $(
                    `.inlineFilterLink[data-target="${val}"][id*="RemoveFilter-"]`
                ).remove();
            }
        });

        updateClearAllButton();
        updateQueryStringObject(name);
        RefreshFilters("yes");
    });

    // Handle sort changes
    $(document).on("change", "#sort", function () {
        if (isLoading) return;

        const value = $(this).val();
        queryStringObject["sort"] = value ? [value] : [];
        RefreshFilters("yes");
    });

    // Handle price range filter
    $(document).on("click", "#pricesort", function () {
        if (isLoading) return;

        const minprice = parseInt($("#from_range").val()) || 0;
        const maxprice = parseInt($("#to_range").val()) || 0;

        if (minprice > 0 || maxprice > 0) {
            queryStringObject["price"] = [`${minprice}-${maxprice}`];
            $("#priceRange").val(`${minprice}-${maxprice}`);

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                $("input[name='price']").val($("#priceRange").val()).click();
            }, 300);
        } else {
            delete queryStringObject["price"];
        }

        RefreshFilters("yes");
    });

    // Handle pagination
    $(document).on("click", ".pagination a", function (e) {
        e.preventDefault();
        if (isLoading) return;

        loadPage($(this).attr("href"));
    });

    // Functions now inside same scope
    function loadPage(url) {
        isLoading = true;
        showLoader();

        const separator = url.includes("?") ? "&" : "?";
        const ajaxUrl = `${url}${separator}json=1`;

        $.ajax({
            url: ajaxUrl,
            type: "GET",
            dataType: "json",
        })
            .done(function (resp) {
                updateProductDisplay(resp.view);
                updatePagination(resp.pagination);
            })
            .fail(handleAjaxError)
            .always(function () {
                isLoading = false;
                hideLoader();
            });
    }

    function showLoader() {
        $("#appendProducts").html(
            '<div class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i><div class="mt-2">Loading...</div></div>'
        );
        $("body").css("overflow", "hidden");
    }

    function hideLoader() {
        $("body").css("overflow", "auto");
    }

    function updateProductDisplay(html) {
        $("#appendProducts").html(html);
        loadAllImages();
    }

    function updatePagination(html) {
        $("#paginationContainer").html(html);
    }

    function loadAllImages() {
        $("img").each(function () {
            const $img = $(this);
            const src = $img.data("src") || $img.attr("data-src");
            if (src && !$img.attr("src")) {
                $img.attr("src", src);
            }
        });
    }

    function handleAjaxError(xhr) {
        console.error("Error:", xhr.statusText);
        $("#appendProducts").html(
            '<div class="alert alert-danger text-center">Error loading content. Please try again.</div>'
        );
    }

    function updateClearAllButton() {
        const $tt = $("#AppenderLinks");
        if (
            $tt.find(".inlineFilterLink").length > 0 &&
            $tt.find(".absClear").length <= 0
        ) {
            $tt.append(
                '<a href="javascript:void(0);" class="absClear">Clear All</a>'
            );
        } else if ($tt.find(".inlineFilterLink").length <= 0) {
            $tt.html(" ");
        }
    }

    function updateQueryStringObject(name) {
        queryStringObject[name] = [];
        $(`input[name="${name}"]:checked`).each(function () {
            queryStringObject[name].push($(this).val());
        });

        if (queryStringObject[name].length === 0) {
            delete queryStringObject[name];
        }
    }

    function RefreshFilters(type) {
        if (type === "yes") {
            filterproducts(queryStringObject);
        } else if (type === "clear-all") {
            filterproducts({});
        }
    }

    function filterproducts(filters) {
        let queryString = "";
        for (const key in filters) {
            if (filters.hasOwnProperty(key) && filters[key].length > 0) {
                queryString +=
                    (queryString ? "&" : "?") +
                    `${key}=${filters[key].join("~")}`;
            }
        }

        loadPage(`${window.location.pathname}${queryString}`);

        if (history.pushState) {
            const newurl = `${window.location.protocol}//${window.location.host}${window.location.pathname}${queryString}`;
            window.history.pushState({ path: newurl }, "", newurl);
        }
    }

    function debounce(func, wait) {
        let timeout;
        return function () {
            const context = this,
                args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                func.apply(context, args);
            }, wait);
        };
    }
    Object.keys(queryStringObject).forEach(name => {
    queryStringObject[name].forEach(val => {
        $(`input[name="${name}"][value="${val}"]`).prop('checked', true);
    });
});
});
