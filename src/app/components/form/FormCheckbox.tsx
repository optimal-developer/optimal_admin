// src/app/components/form/FormCheckbox.tsx
'use client';

import React from 'react';

const FormCheckbox = ({ field, value, onChange, error }: any) => (
    <div className={`${field.field_class_name || 'col-span-1'} flex items-center`}>
        <input
            type="checkbox"
            id={field.name}
            name={field.name}
            checked={!!value}
            onChange={onChange}
            className="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
        />
        <div className="ml-3">
            <label htmlFor={field.name} className="text-sm font-medium text-gray-700">{field.label}</label>
            {field.helperText && <p className="text-gray-500 text-xs">{field.helperText}</p>}
        </div>
        {error && <p className="text-red-500 text-xs mt-1">{error}</p>}
    </div>
);

export default FormCheckbox;
