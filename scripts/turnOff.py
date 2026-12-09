import RPi.GPIO as GPIO
import urllib2
import sys
pin= int(sys.argv[1])
GPIO.setwarnings(False)
GPIO.setmode(GPIO.BOARD)
GPIO.setup(pin,GPIO.OUT)

GPIO.output(pin,False)
                

