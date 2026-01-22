import Link from "next/link";
import { ArrowRight } from "lucide-react";

export default function Home() {
  return (
    <div className="h-screen w-full flex flex-col items-center justify-center relative overflow-hidden">
        {/* Background Ambient */}
        <div className="absolute inset-0 bg-neutral-950">
            <div className="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[500px] aura-gradient opacity-20 blur-3xl rounded-full"></div>
        </div>

        {/* Content */}
        <div className="z-10 text-center flex flex-col items-center">
            <div className="mb-6 relative">
                 <div className="text-[10px] md:text-[12px] tracking-[1em] font-bold text-neutral-500 uppercase animate-fade-in stagger-1">
                    System Ready
                 </div>
            </div>
            
            <h1 className="text-6xl md:text-9xl font-black uppercase tracking-tighter text-white mb-2 animate-fade-in stagger-2 relative">
                Aura
                <span className="text-outline absolute left-1 top-1 -z-10 opacity-50">Aura</span>
            </h1>
            <h1 className="text-6xl md:text-9xl font-black uppercase tracking-tighter text-neutral-800 mb-12 animate-fade-in stagger-3">
                Archive
            </h1>

            <Link href="/library" className="group flex items-center gap-4 px-8 py-4 border border-white/20 hover:bg-white hover:text-black transition-all duration-500 animate-fade-in stagger-4">
                <span className="text-xs font-bold tracking-[0.3em] uppercase">Enter Archive</span>
                <ArrowRight className="w-4 h-4 group-hover:translate-x-1 transition-transform" />
            </Link>
        </div>

        {/* Footer info */}
        <div className="absolute bottom-10 left-10 text-[10px] text-neutral-600 font-mono">
            COORD: 34.0522° N, 118.2437° W
        </div>
    </div>
  );
}
