YUI.add('moodle-availability_booking-form', function (Y, NAME) {

/**
 * JavaScript for form editing completion conditions.
 *
 * @module moodle-availability_booking-form
 */
M.availability_booking = M.availability_booking || {};

/**
 * @class M.availability_booking.form
 * @extends M.core_availability.plugin
 */
M.availability_booking.form = Y.Object(M.core_availability.plugin);

/**
 * Initialises this plugin.
 *
 * @method initInner
 * @param {Array} cms Array of objects containing cmid => name
 */
M.availability_booking.form.initInner = function(cms) {
    this.cms = cms;
};

M.availability_booking.form.getNode = function(json) {
    // Create HTML structure.
    var html = '<span class="col-form-label pe-3"> ' + M.util.get_string('title', 'availability_booking') + '</span>' +
               ' <span class="availability-group mb-3"><label>' +
            '<span>' + M.util.get_string('student_must_text', 'availability_booking') + ' </span>' +
            '<select class="custom-select" name="cm" title="' + M.util.get_string('label_cm', 'availability_booking') + '">' +
            '<option value="0">' + M.util.get_string('choosedots', 'moodle') + '</option>';
    for (var i = 0; i < this.cms.length; i++) {
        var cm = this.cms[i];
        // String has already been escaped using format_string.
        html += '<option value="' + cm.id + '">' + cm.name + '</option>';
    }
    html += '</select><span>' +
                M.util.get_string('grace_period_text', 'availability_booking') +
            ' </span></label> <label><input type="number" name="gt" style="max-width: 60px;" value="0" /></label><span>' +
        M.util.get_string('grace_period_text2', 'availability_booking') + '</span>' ;
    var node = Y.Node.create('<span class="d-flex flex-wrap align-items-center">' + html + '</span>');

    // Set initial values.
    if (json.cm !== undefined &&
            node.one('select[name=cm] > option[value=' + json.cm + ']')) {
        node.one('select[name=cm]').set('value', '' + json.cm);
    }
    if (json.e !== undefined) {
        node.one('input[name=gt]').set('value', '' + json.e);
    }

    // Add event handlers (first time only).
    if (!M.availability_booking.form.addedEvents) {
        M.availability_booking.form.addedEvents = true;
        var root = Y.one('.availability-field');
        root.delegate('change', function() {
            // Whichever dropdown changed, just update the form.
            M.core_availability.form.update();
        }, '.availability_booking select');
    }

    return node;
};

M.availability_booking.form.fillValue = function(value, node) {
    value.cm = parseInt(node.one('select[name=cm]').get('value'), 10);
    value.gt = parseInt(node.one('input[name=gt]').get('value'), 10);
};

M.availability_booking.form.fillErrors = function(errors, node) {
    var cmid = parseInt(node.one('select[name=cm]').get('value'), 10);
    if (cmid === 0) {
        errors.push('availability_booking:error_selectcmid');
    }
};


}, '@VERSION@', {"requires": ["base", "node", "event", "moodle-core_availability-form"]});
