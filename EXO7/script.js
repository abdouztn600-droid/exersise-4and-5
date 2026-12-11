$(document).ready(function () {
  let timer;

  $("#searchName").on("keyup", function () {
    const query = $(this).val().trim();
    clearTimeout(timer);

    if (query.length < 2) {
      $("#suggestions").empty();
      return;
    }

    timer = setTimeout(function () {
      $.ajax({
        url: "search_suggestions.php",
        method: "GET",
        data: { q: query },
        dataType: "json",
        success: function (names) {
          const $list = $("#suggestions").empty();

          if (names.length === 0) {
            $list.append("<li>No results</li>");
            return;
          }

          $.each(names, function (i, name) {
            $("<li>").text(name).appendTo($list);
          });
        },
        error: function () {
          $("#suggestions").html("<li>Error loading suggestions</li>");
        }
      });
    }, 300);
  });

  $("#suggestions").on("click", "li", function () {
    const name = $(this).text();
    $("#searchName").val(name);
    $("#suggestions").empty();

    $("table tbody tr").filter(function () {
      $(this).toggle(
        $(this).text().toLowerCase().indexOf(name.toLowerCase()) > -1
      );
    });
  });
});