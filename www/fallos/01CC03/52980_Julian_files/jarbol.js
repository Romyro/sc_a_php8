$(function () {
    var
        $table = $('#tree-table'),
        rows = $table.find('tr');

    rows.each(function (index, row) {
        var
            $row = $(row),
            level = $row.data('level'),
            id = $row.data('id'),
            $columnName = $row.find('td[data-column="name"]'),
            children = $table.find('tr[data-parent="' + id + '"]');

        if (children.length) {
            var expander = $columnName.prepend('' +
                '<span class="treegrid-expander glyphicon glyphicon-folder-close"></span>' +
                '');

            children.hide();

            expander.on('click', function (e) {
                //console.log(this.name);
                var $target = $(e.target);

                 if ($target.hasClass('pipo')) {
                  return false;
                 }


                if ($target.hasClass('glyphicon-folder-close')) {
                    $target
                        .removeClass('glyphicon-folder-close')
                        .addClass('glyphicon-folder-open');

                    children.show();
                } else {
                    $target
                        .removeClass('glyphicon-folder-open')
                        .addClass('glyphicon-folder-close');

                    reverseHide($table, $row);
                }
            });
        }

        $columnName.prepend('' +
            '<span class="treegrid-indent" style="width:' + 15 * level + 'px"></span>' +
           '');
    });

    // Reverse hide all elements
    reverseHide = function (table, element) {
        var
            $element = $(element),
            id = $element.data('id'),
            children = table.find('tr[data-parent="' + id + '"]');

        if (children.length) {
            children.each(function (i, e) {
                reverseHide(table, e);
            });

            $element
                .find('.glyphicon-folder-open')
                .removeClass('glyphicon-folder-open')
                .addClass('glyphicon-folder-close');

            children.hide();
        }
    };
});
