// src/app/components/form/GenerateFormFields.tsx
'use client';

import React from 'react';
import FormInput from './FormInput';
import FormTextarea from './FormTextarea';
import FormSelect from './FormSelect';
import FormCheckbox from './FormCheckbox';
import FormFile from './FormFile';
import FormRepeater from './FormRepeater';

interface GenerateFormFieldsProps {
    formFields: any[];
    formData: any;
    handleInputChange: (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => void;
    formErrors: any;
}

const GenerateFormFields: React.FC<GenerateFormFieldsProps> = ({
    formFields,
    formData,
    handleInputChange,
    formErrors,
}) => {
    
    // Fungsi untuk merender field individual
    const renderField = (field: any) => {
        const value = formData[field.name];
        const error = formErrors[field.name];

        // Logika untuk menampilkan/menyembunyikan field berdasarkan checkbox
        // Ini adalah implementasi dari efek 'toggle_visibility'
        let isVisible = true;
        // Cari field lain (checkbox) yang mungkin mengontrol visibilitas field ini
        const controllerField = formFields.find(f => f.toggle_target_field === field.name);
        if (controllerField) {
            const controllerValue = formData[controllerField.name]; // Nilai checkbox (true/false)
            if (controllerField.toggle_effect === 'show_if_checked') {
                isVisible = !!controllerValue;
            } else if (controllerField.toggle_effect === 'hide_if_checked') {
                isVisible = !controllerValue;
            }
        }
        if (!isVisible) {
            return null; // Jangan render field ini
        }

        switch (field.type) {
            case 'textarea':
                return <FormTextarea field={field} value={value || ''} onChange={handleInputChange} error={error} />;
            case 'select':
                return <FormSelect field={field} value={value || ''} formData={formData} onChange={handleInputChange} error={error} />;
            case 'checkbox':
                return <FormCheckbox field={field} value={value || false} onChange={handleInputChange} error={error} />;
            case 'file':
                return <FormFile field={field} onChange={handleInputChange} error={error} />;
            case 'repeater':
                // Untuk repeater, kita perlu handler khusus karena valuenya adalah array of objects
                const handleRepeaterChange = (e: { target: { name: string, value: any } }) => {
                    const { name, value } = e.target;
                    // Ini adalah cara sederhana, di komponen utama (page.tsx) kita akan
                    // menyatukannya ke dalam satu handleInputChange yang lebih cerdas
                    handleInputChange(e as any);
                };
                return <FormRepeater field={field} value={value || []} onChange={handleRepeaterChange} error={error} />;
            case 'text':
            case 'email':
            case 'tel':
            default:
                return <FormInput field={field} value={value || ''} onChange={handleInputChange} error={error} />;
        }
    };

    return (
        <div className={`grid ${formData.form_class_name || 'grid-cols-1'} gap-6`}>
            {formFields.map(field => (
                <div key={field.name}>
                    {renderField(field)}
                </div>
            ))}
        </div>
    );
};

export default GenerateFormFields;
