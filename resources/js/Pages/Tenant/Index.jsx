import React from "react";
import { Link } from "@inertiajs/react";

export default function Index({ tenants = [] }) {
    return (
        <div className="p-8 bg-gray-50 min-h-screen">
            <div className="flex justify-between items-center mb-6">
                <h1 className="text-2xl font-bold text-gray-800">
                    Tenant List
                </h1>
                <Link
                    href="/tenants/create"
                    className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                >
                    + Create Tenant
                </Link>
            </div>

            {tenants.length === 0 ? (
                <p className="text-gray-500">No tenants found.</p>
            ) : (
                <div className="bg-white rounded shadow">
                    <table className="min-w-full border-collapse">
                        <thead>
                            <tr className="bg-gray-100 text-left text-sm font-semibold text-gray-700">
                                <th className="px-4 py-2 border-b">Name</th>
                                <th className="px-4 py-2 border-b">Email</th>
                                {/* <th className="px-4 py-2 border-b">Actions</th> */}
                                <th className="px-4 py-2 border-b">Database</th>
                            </tr>
                        </thead>
                        <tbody>
                            {tenants.map((tenant) => (
                                <tr
                                    key={tenant.id}
                                    className="hover:bg-gray-50"
                                >
                                    <td className="px-4 py-2 border-b">
                                        {tenant.name}
                                    </td>
                                    <td className="px-4 py-2 border-b">
                                        {tenant.email}
                                    </td>
                                    {/* <td className="px-4 py-2 border-b">
                                        <Link
                                            href={`/tenants/${tenant.id}/edit`}
                                            className="text-blue-600 hover:underline"
                                        >
                                            Edit
                                        </Link>
                                    </td> */}
                                    <td className="px-4 py-2 border-b">
                                        {tenant.db_name}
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
