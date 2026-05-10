<?php
/**
 * Validation Helper
 * يحتوي على وظائف التحقق من صحة البيانات
 */

class Validation {
    
    private $errors = [];
    
    public function required($field, $value, $label = null) {
        if (empty(trim($value))) {
            $this->errors[$field] = ($label ?? $field) . ' مطلوب';
            return false;
        }
        return true;
    }
    
    public function email($field, $value, $label = null) {
        if (!Security::isValidEmail($value)) {
            $this->errors[$field] = ($label ?? $field) . ' غير صحيح';
            return false;
        }
        return true;
    }
    
    public function minLength($field, $value, $min, $label = null) {
        if (strlen($value) < $min) {
            $this->errors[$field] = ($label ?? $field) . " يجب أن يكون على الأقل $min أحرف";
            return false;
        }
        return true;
    }
    
    public function maxLength($field, $value, $max, $label = null) {
        if (strlen($value) > $max) {
            $this->errors[$field] = ($label ?? $field) . " يجب ألا يتجاوز $max حرف";
            return false;
        }
        return true;
    }
    
    public function numeric($field, $value, $label = null) {
        if (!is_numeric($value)) {
            $this->errors[$field] = ($label ?? $field) . ' يجب أن يكون رقماً';
            return false;
        }
        return true;
    }
    
    public function positiveInteger($field, $value, $label = null) {
        if (!filter_var($value, FILTER_VALIDATE_INT) || $value < 0) {
            $this->errors[$field] = ($label ?? $field) . ' يجب أن يكون رقماً صحيحاً موجباً';
            return false;
        }
        return true;
    }
    
    public function strongPassword($field, $value, $label = null) {
        if (!Security::isStrongPassword($value)) {
            $this->errors[$field] = ($label ?? $field) . ' يجب أن تحتوي على 8 أحرف على الأقل، حرف كبير، حرف صغير، ورقم';
            return false;
        }
        return true;
    }
    
    public function matches($field, $value, $matchValue, $label = null, $matchLabel = null) {
        if ($value !== $matchValue) {
            $this->errors[$field] = ($label ?? $field) . ' و' . ($matchLabel ?? 'التأكيد') . ' غير متطابقين';
            return false;
        }
        return true;
    }
    
    public function between($field, $value, $min, $max, $label = null) {
        if ($value < $min || $value > $max) {
            $this->errors[$field] = ($label ?? $field) . " يجب أن يكون بين $min و $max";
            return false;
        }
        return true;
    }
    
    public function in($field, $value, $allowedValues, $label = null) {
        if (!in_array($value, $allowedValues)) {
            $this->errors[$field] = ($label ?? $field) . ' قيمة غير صالحة';
            return false;
        }
        return true;
    }
    
    public function phone($field, $value, $label = null) {
        // تنسيق بسيط للأرقام السعودية (05xxxxxxxx)
        if (!preg_match('/^(05|5)[0-9]{8}$/', $value)) {
            $this->errors[$field] = ($label ?? $field) . ' غير صحيح (مثال: 0512345678)';
            return false;
        }
        return true;
    }
    
    public function date($field, $value, $label = null) {
        if (!strtotime($value)) {
            $this->errors[$field] = ($label ?? $field) . ' تاريخ غير صحيح';
            return false;
        }
        return true;
    }
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function getError($field) {
        return $this->errors[$field] ?? null;
    }
    
    public function hasErrors() {
        return !empty($this->errors);
    }
    
    public function clearErrors() {
        $this->errors = [];
    }
}
