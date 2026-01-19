(function(api) {

    api.sectionConstructor['bike-repair-garage-upsell'] = api.Section.extend({
        attachEvents: function() {},
        isContextuallyActive: function() {
            return true;
        }
    });

})(wp.customize);