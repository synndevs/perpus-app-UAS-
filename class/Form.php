<?php
class Form {
    const CSS = 'w-full border border-slate-300 rounded-lg px-3 py-2';
    private $html = '';
    public function input($name, $label, $type = 'text', $value = '') {
        $this->html .= "<label class='block'>$label<input class='" . self::CSS . "' type='$type' name='$name' value='" . e($value) . "' required></label>";
        return $this;
    }
    public function textarea($name, $label, $value = '') {
        $this->html .= "<label class='block'>$label<textarea class='" . self::CSS . "' name='$name' rows='6' required>" . e($value) . "</textarea></label>";
        return $this;
    }
    public function render($title, $button) {
        return "<form method='post' class='max-w-lg mx-auto bg-white p-5 rounded-xl shadow space-y-3'><h1 class='text-xl font-bold'>$title</h1>"
            . "<input type='hidden' name='csrf' value='{$_SESSION['csrf']}'>{$this->html}"
            . "<button class='w-full bg-indigo-600 text-white rounded-lg py-2'>$button</button></form>";
    }
}
