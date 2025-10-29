import React from "react";
import { useForm } from "@inertiajs/react";

export default function Login() {
    const { data, setData, post } = useForm({
        email: "",
        password: "",
    });

    const submit = (e) => {
        e.preventDefault();
        post(route("tenant.login.post"));
    };

    return (
        <div className="min-h-screen flex items-center justify-center bg-gray-100">
            <form
                onSubmit={submit}
                className="bg-white p-6 rounded-lg shadow-md w-full max-w-sm"
            >
                <h1 className="text-xl font-semibold text-center mb-4">
                    Tenant Login
                </h1>

                <input
                    type="email"
                    placeholder="Email"
                    value={data.email}
                    onChange={(e) => setData("email", e.target.value)}
                    className="w-full mb-3 border rounded px-3 py-2 focus:ring focus:ring-blue-300 focus:outline-none"
                />

                <input
                    type="password"
                    placeholder="Password"
                    value={data.password}
                    onChange={(e) => setData("password", e.target.value)}
                    className="w-full mb-4 border rounded px-3 py-2 focus:ring focus:ring-blue-300 focus:outline-none"
                />

                <button
                    type="submit"
                    className="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition"
                >
                    Login
                </button>
            </form>
        </div>
    );
}
