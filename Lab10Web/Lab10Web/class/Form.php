<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $enctype;

    public function __construct($action = "", $submit = "Submit Form", $enctype = "")
    {
        $this->action  = $action;
        $this->submit  = $submit;
        $this->enctype = $enctype;
    }

    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "number", "file", "hidden"];
        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name"    => $name,
            "label"   => $label,
            "type"    => $type,
            "options" => $options,
            "attrs"   => $attrs,
            "value"   => $attrs["value"] ?? ""
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function renderAttrs(array $attrs, array $exclude = ["value"]): string
    {
        $html = "";
        foreach ($attrs as $k => $v) {
            if (in_array($k, $exclude, true) || $v === false || $v === null) {
                continue;
            }
            if ($v === true) {
                $html .= " " . $this->e($k);
            } else {
                $html .= ' ' . $this->e($k) . '="' . $this->e($v) . '"';
            }
        }
        return $html;
    }

    public function displayForm()
    {
        $encAttr = $this->enctype !== "" ? ' enctype="' . $this->e($this->enctype) . '"' : "";
        echo '<form action="' . $this->e($this->action) . '" method="post"' . $encAttr . '>';
        echo '<table class="form-table">';

        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $label = $this->e($field["label"]);
            $val   = $field["value"];
            $extra = $this->renderAttrs($field["attrs"]);

            if ($field["type"] === "hidden") {
                echo '<input type="hidden" name="' . $name . '" value="' . $this->e($val) . '"' . $extra . '>';
                continue;
            }

            echo '<tr><td><label>' . $label . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $extra . '>' . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $extra . '>';
                    foreach ($field["options"] as $k => $v) {
                        $selected = ((string)$k === (string)$val) ? ' selected="selected"' : '';
                        echo '<option value="' . $this->e($k) . '"' . $selected . '>' . $this->e($v) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $k => $v) {
                        $checked = ((string)$k === (string)$val) ? ' checked="checked"' : '';
                        echo '<label class="inline-opt"><input type="radio" name="' . $name . '" value="' . $this->e($k) . '"' . $checked . $extra . '> ' . $this->e($v) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $selectedArr = is_array($val) ? array_map("strval", $val) : [];
                    foreach ($field["options"] as $k => $v) {
                        $checked = in_array((string)$k, $selectedArr, true) ? ' checked="checked"' : '';
                        echo '<label class="inline-opt"><input type="checkbox" name="' . $name . '[]" value="' . $this->e($k) . '"' . $checked . $extra . '> ' . $this->e($v) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '" value="' . $this->e($val) . '"' . $extra . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($val) . '"' . $extra . '>';
                    break;

                case "number":
                    echo '<input type="number" name="' . $name . '" value="' . $this->e($val) . '"' . $extra . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '"' . $extra . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($val) . '"' . $extra . '>';
                    break;
            }

            echo '</td></tr>';
        }

        echo '<tr><td></td><td><button type="submit" name="submit" value="1" class="btn">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
