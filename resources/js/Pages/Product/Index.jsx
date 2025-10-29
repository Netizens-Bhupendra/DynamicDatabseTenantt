import React from "react";
import { Link } from "@inertiajs/react";

export default function Index({ products = [] }) {
    return (
        <div className="p-8 bg-gray-50 min-h-screen">
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold text-gray-800">
                    Product List
                </h1>
                <Link
                    href="/products/create"
                    className="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                >
                    + Add Product
                </Link>
            </div>

            {products.length === 0 ? (
                <p className="text-gray-500">No products available.</p>
            ) : (
                <div className="bg-white rounded shadow">
                    <table className="min-w-full border-collapse">
                        <thead>
                            <tr className="bg-gray-100 text-left text-sm font-semibold text-gray-700">
                                <th className="px-4 py-2 border-b">Name</th>
                                <th className="px-4 py-2 border-b">Price</th>
                                <th className="px-4 py-2 border-b">Tenant</th>
                                <th className="px-4 py-2 border-b">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {products.map((product) => (
                                <tr
                                    key={product.id}
                                    className="hover:bg-gray-50"
                                >
                                    <td className="px-4 py-2 border-b">
                                        {product.name}
                                    </td>
                                    <td className="px-4 py-2 border-b">
                                        ₹{product.price}
                                    </td>
                                    <td className="px-4 py-2 border-b">
                                        {product.tenant?.name || "—"}
                                    </td>
                                    <td className="px-4 py-2 border-b">
                                        <Link
                                            href={`/products/${product.id}/edit`}
                                            className="text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </div>
    );
}
