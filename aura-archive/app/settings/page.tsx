'use client';

import { useState } from 'react';
import { RefreshCw, Database, AlertCircle, CheckCircle } from 'lucide-react';

export default function SettingsPage() {
  const [importing, setImporting] = useState(false);
  const [result, setResult] = useState<{ imported: number, skipped: number, errors: string[] } | null>(null);

  const handleImport = async () => {
    setImporting(true);
    setResult(null);
    try {
        const res = await fetch('/api/import', { method: 'POST' });
        const data = await res.json();
        if (data.error) {
            alert("Error: " + data.error);
        } else {
            setResult(data);
        }
    } catch (e) {
        alert("Import failed to connect.");
    } finally {
        setImporting(false);
    }
  };

  return (
    <div className="min-h-screen p-10 max-w-4xl mx-auto">
        <h1 className="text-4xl font-black uppercase tracking-widest text-white mb-12">Settings</h1>

        <div className="bg-neutral-900/50 border border-neutral-800 rounded-lg p-8">
            <div className="flex items-start gap-6">
                <div className="p-4 bg-neutral-800 rounded-full">
                    <Database className="w-8 h-8 text-neutral-400" />
                </div>
                <div className="flex-1">
                    <h2 className="text-xl font-bold text-white mb-2">Local Asset Sync</h2>
                    <p className="text-neutral-400 text-sm mb-6 leading-relaxed">
                        Scan the local <code>nayinom</code> directory and synchronize new assets into the Aura Archive database. 
                        Files will be copied to the internal storage securely.
                    </p>

                    <button 
                        onClick={handleImport}
                        disabled={importing}
                        className="flex items-center gap-3 px-6 py-3 bg-white text-black font-bold uppercase tracking-widest text-xs hover:bg-neutral-200 disabled:opacity-50 transition-colors"
                    >
                        {importing ? (
                            <RefreshCw className="w-4 h-4 animate-spin" />
                        ) : (
                            <RefreshCw className="w-4 h-4" />
                        )}
                        {importing ? 'Syncing...' : 'Start Synchronization'}
                    </button>

                    {result && (
                        <div className="mt-8 p-6 bg-black border border-neutral-800 rounded flex flex-col gap-2 animate-fade-in">
                            <div className="flex items-center gap-2 text-green-500 font-bold text-sm">
                                <CheckCircle className="w-4 h-4" />
                                Import Complete
                            </div>
                            <div className="grid grid-cols-2 gap-4 mt-2">
                                <div className="bg-neutral-900 p-3 rounded">
                                    <span className="block text-xs text-neutral-500 uppercase tracking-wider">New Items</span>
                                    <span className="text-xl font-mono text-white">{result.imported}</span>
                                </div>
                                <div className="bg-neutral-900 p-3 rounded">
                                    <span className="block text-xs text-neutral-500 uppercase tracking-wider">Skipped</span>
                                    <span className="text-xl font-mono text-white">{result.skipped}</span>
                                </div>
                            </div>
                            {result.errors.length > 0 && (
                                <div className="mt-4 text-red-400 text-xs">
                                    <p className="font-bold mb-1 flex items-center gap-2">
                                        <AlertCircle className="w-3 h-3" /> Errors ({result.errors.length})
                                    </p>
                                    <ul className="list-disc list-inside opacity-70">
                                        {result.errors.slice(0, 5).map((e, i) => <li key={i}>{e}</li>)}
                                    </ul>
                                </div>
                            )}
                        </div>
                    )}
                </div>
            </div>
        </div>
    </div>
  );
}
