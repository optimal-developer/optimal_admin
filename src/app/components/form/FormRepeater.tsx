// src/app/components/form/FormRepeater.tsx
'use client';

import React from 'react';
import FormInput from './FormInput'; // Asumsi repeater hanya berisi text input untuk saat ini
// Anda bisa mengimpor komponen lain jika repeater perlu merender tipe field yang lebih beragam

const FormRepeater = ({ field, value, onChange, error }: any) => {
    // Pastikan value adalah array
    const items = Array.isArray(value) ? value : [];

    const handleAddItem = () => {
        // Buat item baru berdasarkan repeater_fields dari definisi
        const newItem = field.repeater_fields.reduce((acc: any, f: any) => ({ ...acc, [f.name]: '' }), {});
        onChange({ target: { name: field.name, value: [...items, newItem] } });
    };

    const handleRemoveItem = (index: number) => {
        const newValue = items.filter((_: any, i: number) => i !== index);
        onChange({ target: { name: field.name, value: newValue } });
    };

    const handleItemChange = (index: number, e: React.ChangeEvent<HTMLInputElement>) => {
        const { name, value: itemValue } = e.target;
        const newItems = [...items];
        newItems[index] = { ...newItems[index], [name]: itemValue };
        onChange({ target: { name: field.name, value: newItems } });
    };

    return (
        <div className={`${field.field_class_name || 'col-span-1'} p-4 border rounded-md mb-4`}>
            <label className="block text-lg font-medium text-gray-900 mb-2">{field.label}</label>
            {field.helperText && <p className="text-gray-500 text-sm mb-4">{field.helperText}</p>}

            {items.map((item: any, index: number) => (
                <div key={index} className="p-3 border rounded-md mb-3 relative">
                    <h4 className="font-semibold mb-2">Item #{index + 1}</h4>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {field.repeater_fields.map((subField: any) => {
                            // Di sini Anda bisa menambahkan switch case jika sub-field bisa berbagai tipe
                            return (
                                <FormInput
                                    key={subField.name}
                                    field={subField}
                                    value={item[subField.name] || ''}
                                    onChange={(e: any) => handleItemChange(index, e)}
                                    // error={...} // Penanganan error bisa ditambahkan
                                />
                            );
                        })}
                    </div>
                    <button
                        type="button"
                        onClick={() => handleRemoveItem(index)}
                        className="absolute top-2 right-2 text-red-500 hover:text-red-700"
                    >
                        &times;
                    </button>
                </div>
            ))}
            <button
                type="button"
                onClick={handleAddItem}
                className="mt-2 text-sm text-blue-600 hover:text-blue-800"
            >
                + {field.addActionLabel || 'Tambah Item'}
            </button>
            {error && typeof error === 'string' && <p className="text-red-500 text-xs mt-1">{error}</p>}
        </div>
    );
};

export default FormRepeater;
