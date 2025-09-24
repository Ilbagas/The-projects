import pyttsx3 
import speech_recognition as sr
from datetime import datetime
import wikipedia as wiki
import webbrowser as wbb
import os
import smtplib

print('Initializing TTS....')

MASTER = "bagas"

engine = pyttsx3.init("sapi5")
voices = engine.getProperty("voices")
engine.setProperty('voice',voices[0].id)

#speak
def speak(text):
    engine.say(text)
    engine.runAndWait()

#function
def wishMe():
    hour = int(datetime.now().hour)

    if hour >= 0 and hour < 12 :
        speak('Good Morning'+ MASTER)
    elif hour >= 12 and hour < 15 :
        speak('Good Afternoon',MASTER)
    elif hour >= 15 and hour < 18 : 
        speak('Good Evening',MASTER)
    elif hour >=18 and hour < 0 :
        speak('Good Afternoon',MASTER)

#microfone
def takeCommand():
    r = sr.Recognizer()
    with sr.Microphone() as source:
        print ('Listening...')
        audio = r.listen(source)

    try: 
        print('Recognizing...')
        query = r.recognize_google(audio,language = "id-ID")
        print (f"user said : {query}\n")
    except Exception as e :
        print ('Say that again please!')
        query = None
    
    return query

#main program start here 
speak("Helloww my name is T T S, what can i help u today?")
query = takeCommand()

#logic 

if query and 'wikipedia' in query.lower():
    speak('Just a second...')
    query = query.replace('wikipedia',"")
    try:
        result = wiki.summary(query, sentences=1, auto_suggest=True)
        print(result)
        speak(result)
    except wiki.exceptions.PageError:
        speak("Sorry, I could not find anything on Wikipedia for that.")
    except wiki.exceptions.DisambiguationError as e:
        speak("Your query is too ambiguous, please be more specific.")

elif query and 'time' in query.lower():
    speak('Just a second..., time right now is')
    now = datetime.now()
    current_time = now.strftime("%H:%M")
    try:
        speak(current_time)
        print(current_time)
    except wiki.exceptions.PageError:
        speak("Sorry, I could not find anything on Wikipedia for that.")
    except wiki.exceptions.DisambiguationError as e:
        speak("Your query is too ambiguous, please be more specific.")

elif 'open youtube' in query.lower() or 'youtube' in query.lower():
    url = 'https://www.youtube.com'
    chrome_path = 'C://Program Files//Google//Chrome//Application//chrome.exe %s'

    speak('Just a second, Opening YouTube')
    try:
        wbb.get(chrome_path).open(url)
    except wiki.exceptions.PageError:
        speak("Sorry, I could not find anything on Wikipedia for that.")
    except wiki.exceptions.DisambiguationError as e:
        speak("Your query is too ambiguous, please be more specific.")

elif 'open gemini' in query.lower() or 'gemini' in query.lower():
    url = 'https://gemini.google.com/app/28e0d9930d2f3e1a'
    chrome_path = 'C://Program Files//Google//Chrome//Application//chrome.exe %s'

    speak('Just a second, Opening Gemini AI')
    try: 
        wbb.get(chrome_path).open(url)
    except wiki.exceptions.PageError:
        speak("Sorry, I could not find anything on Wikipedia for that.")
    except wiki.exceptions.DisambiguationError as e:
        speak("Your query is too ambiguous, please be more specific.")


