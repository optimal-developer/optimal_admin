// src/app/components/form/FormTextarea.tsx
'use client';

import React from 'react';

const FormTextarea = ({ field, value, onChange, error }: any) => (
    <div className={field.field_class_name || 'col-span-1'}>
        <label htmlFor={field.name} className="block text-sm font-medium text-gray-700">{field.label}</label>
        <textarea
            id={field.name}
            name={field.name}
            value={value}
            onChange={onChange}
            placeholder={field.placeholder}
            rows={4}
            className="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
        />
        {error && <p className="text-red-500 text-xs mt-1">{error}</p>}
        {field.helperText && <p className="text-gray-500 text-xs mt-1">{field.helperText}</p>}
    </div>
);

export default FormTextarea;
