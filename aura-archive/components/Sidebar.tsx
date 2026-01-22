'use client';

import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { Home, Library, Upload, Layers, Users, Settings, Aperture } from 'lucide-react';
import clsx from 'clsx';

const navItems = [
  { name: 'Home', icon: Home, path: '/' },
  { name: 'Library', icon: Library, path: '/library' },
  { name: 'Collections', icon: Layers, path: '/collections' },
  { name: 'Shared', icon: Users, path: '/shared' },
  { name: 'Settings', icon: Settings, path: '/settings' },
];

export default function Sidebar() {
  const pathname = usePathname();

  return (
    <aside className="fixed left-0 top-0 h-screen w-20 md:w-24 border-r border-neutral-900 bg-black z-50 flex flex-col items-center py-10">
      
      {/* Brand Icon */}
      <div className="mb-16">
        <div className="w-10 h-10 md:w-12 md:h-12 bg-white rounded-full flex items-center justify-center shadow-[0_0_20px_rgba(255,255,255,0.3)]">
          <Aperture className="text-black w-6 h-6 md:w-8 md:h-8 animate-spin-slow" />
        </div>
      </div>

      {/* Navigation */}
      <nav className="flex-1 flex flex-col gap-8 w-full">
        {navItems.map((item) => {
          const isActive = pathname === item.path;
          return (
            <Link 
              key={item.name} 
              href={item.path}
              className="group relative flex items-center justify-center w-full"
            >
              <div className={clsx(
                "absolute right-0 h-8 w-1 rounded-l-full transition-all duration-300",
                isActive ? "bg-white" : "bg-transparent scale-y-0 group-hover:scale-y-50 group-hover:bg-neutral-800"
              )} />
              
              <item.icon 
                strokeWidth={1.5}
                className={clsx(
                  "w-6 h-6 md:w-7 md:h-7 transition-all duration-300",
                  isActive ? "text-white" : "text-neutral-600 group-hover:text-white"
                )} 
              />
              
              {/* Tooltip */}
              <span className="absolute left-full ml-4 px-2 py-1 bg-white text-black text-[10px] font-bold uppercase tracking-widest rounded opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-300 pointer-events-none whitespace-nowrap z-50">
                {item.name}
              </span>
            </Link>
          );
        })}
      </nav>

      {/* Footer / Status */}
      <div className="mt-auto flex flex-col items-center gap-4">
        <div className="w-1 h-1 bg-green-500 rounded-full shadow-[0_0_10px_#22c55e]"></div>
        <span className="text-[8px] text-neutral-700 font-mono tracking-widest rotate-180" style={{ writingMode: 'vertical-rl' }}>
           V 2.5
        </span>
      </div>

    </aside>
  );
}
