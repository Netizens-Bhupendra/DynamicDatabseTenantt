import React from "react";
import { useForm } from "@inertiajs/react";

export default function Create() {
    const { data, setData, post } = useForm({
        name: "",
        price: "",
    });

    const submit = (e) => {
        e.preventDefault();
        post("/products");
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <form
                onSubmit={submit}
                className="bg-white p-6 rounded-lg shadow-md w-full max-w-sm"
            >
                <h1 className="text-xl font-semibold text-center mb-4">
                    Add Product
                </h1>

                <input
                    type="text"
                    placeholder="Product Name"
                    value={data.name}
                    onChange={(e) => setData("name", e.target.value)}
                    className="w-full mb-3 border rounded px-3 py-2 focus:ring focus:ring-green-300 focus:outline-none"
                />

                <input
                    type="number"
                    placeholder="Price"
                    value={data.price}
                    onChange={(e) => setData("price", e.target.value)}
                    className="w-full mb-4 border rounded px-3 py-2 focus:ring focus:ring-green-300 focus:outline-none"
                />

                <button
                    type="submit"
                    className="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition"
                >
                    Save
                </button>
            </form>
        </div>
    );
}
